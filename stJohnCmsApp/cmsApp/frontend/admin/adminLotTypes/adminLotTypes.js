document.addEventListener('DOMContentLoaded', () => {
    let lotTypes = [];
    
    const lotTypesTableBody = document.getElementById('lotTypesTableBody');
    const editLotTypeModal = new bootstrap.Modal(document.getElementById('editLotTypeModal'));
    const editLotTypeForm = document.getElementById('editLotTypeForm');
    const saveLotTypeBtn = document.getElementById('saveLotTypeBtn');
    
    // Format currency
    const formatCurrency = (amount) => {
        return new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(amount);
    };
    
    // Format date
    const formatDate = (dateString) => {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    };
    
    // Fetch lot types
    const fetchLotTypes = async () => {
        try {
            const response = await fetch('../../../../cms.api/getLotTypes.php', {
                credentials: 'include'
            });
            
            // Get response text first to see what we're dealing with
            const responseText = await response.text();
            console.log('Response status:', response.status);
            console.log('Response text:', responseText);
            
            if (!response.ok) {
                // Try to parse as JSON for error message
                let errorMessage = `HTTP error! status: ${response.status}`;
                try {
                    const errorData = JSON.parse(responseText);
                    errorMessage = errorData.message || errorMessage;
                } catch (e) {
                    errorMessage = responseText || errorMessage;
                }
                throw new Error(errorMessage);
            }
            
            const data = JSON.parse(responseText);
            
            if (data.status === 'success') {
                lotTypes = data.data;
                renderTable();
            } else {
                throw new Error(data.message || 'Failed to fetch lot types');
            }
        } catch (error) {
            console.error('Error fetching lot types:', error);
            lotTypesTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center p-4 text-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Error:</strong> ${error.message || 'Failed to load lot types. Please try refreshing the page.'}
                        <br><small class="text-muted">Check browser console for more details.</small>
                    </td>
                </tr>
            `;
        }
    };
    
    // Render table
    const renderTable = () => {
        if (lotTypes.length === 0) {
            lotTypesTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center p-4">
                        No lot types found.
                    </td>
                </tr>
            `;
            return;
        }
        
        lotTypesTableBody.innerHTML = lotTypes.map(lotType => `
            <tr>
                <td>
                    <strong>${lotType.typeName}</strong>
                    ${lotType.description ? `<br><small class="text-muted">${lotType.description}</small>` : ''}
                </td>
                <td>${formatCurrency(lotType.price)}</td>
                <td>
                    <span class="badge bg-success">${formatCurrency(lotType.monthlyPayment)}</span>
                </td>
                <td>
                    <span class="badge bg-info">${lotType.paymentMonths || 50} months</span>
                </td>
                <td>
                    <small class="text-muted">${lotType.updatedAt ? formatDate(lotType.updatedAt) : 'N/A'}</small>
                </td>
                <td class="text-center">
                    <button class="btn btn-sm btn-primary" onclick="editLotType(${lotType.lotTypeId})">
                        <i class="fas fa-edit me-1"></i>Edit
                    </button>
                </td>
            </tr>
        `).join('');
    };
    
    // Edit lot type
    window.editLotType = (lotTypeId) => {
        const lotType = lotTypes.find(lt => lt.lotTypeId === lotTypeId);
        
        if (!lotType) {
            alert('Lot type not found');
            return;
        }
        
        document.getElementById('editLotTypeId').value = lotType.lotTypeId;
        document.getElementById('editTypeName').value = lotType.typeName;
        document.getElementById('editPrice').value = lotType.price;
        document.getElementById('editMonthlyPayment').value = lotType.monthlyPayment;
        document.getElementById('editPaymentMonths').value = lotType.paymentMonths || 50;
        document.getElementById('editDescription').value = lotType.description || '';
        
        editLotTypeModal.show();
    };
    
    // Save lot type
    saveLotTypeBtn.addEventListener('click', async () => {
        if (!editLotTypeForm.checkValidity()) {
            editLotTypeForm.reportValidity();
            return;
        }
        
        const lotTypeId = parseInt(document.getElementById('editLotTypeId').value);
        const typeName = document.getElementById('editTypeName').value.trim();
        const price = parseFloat(document.getElementById('editPrice').value);
        const monthlyPayment = parseFloat(document.getElementById('editMonthlyPayment').value);
        const paymentMonths = parseInt(document.getElementById('editPaymentMonths').value);
        const description = document.getElementById('editDescription').value.trim();
        
        // Validate
        if (price < 0 || monthlyPayment < 0) {
            alert('Price and monthly payment cannot be negative');
            return;
        }
        
        if (paymentMonths < 1) {
            alert('Payment months must be at least 1');
            return;
        }
        
        if (monthlyPayment > price) {
            if (!confirm('Warning: Monthly payment is greater than total price. Continue anyway?')) {
                return;
            }
        }
        
        saveLotTypeBtn.disabled = true;
        saveLotTypeBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
        
        try {
            const response = await fetch('../../../../cms.api/updateLotType.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                credentials: 'include',
                body: JSON.stringify({
                    lotTypeId: lotTypeId,
                    typeName: typeName,
                    price: price,
                    monthlyPayment: monthlyPayment,
                    paymentMonths: paymentMonths,
                    description: description || null
                })
            });
            
            const data = await response.json();
            
            if (data.status === 'success') {
                alert('✅ Lot type updated successfully!\n\nNote: This change will only affect NEW reservations.');
                editLotTypeModal.hide();
                editLotTypeForm.reset();
                await fetchLotTypes();
            } else {
                throw new Error(data.message || 'Failed to update lot type');
            }
        } catch (error) {
            console.error('Error updating lot type:', error);
            alert('❌ Error: ' + error.message);
        } finally {
            saveLotTypeBtn.disabled = false;
            saveLotTypeBtn.innerHTML = '<i class="fas fa-save me-2"></i>Save Changes';
        }
    });
    
    // Close modal handler
    document.getElementById('editLotTypeModal').addEventListener('hidden.bs.modal', () => {
        editLotTypeForm.reset();
    });
    
    // Initial load
    fetchLotTypes();
});

