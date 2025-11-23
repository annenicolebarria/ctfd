document.addEventListener('DOMContentLoaded', function () {

  const endpoints = {
    get: `/stJohnCmsApp/cms.api/get_lots.php`
  };

  function findVectorSource() {
    if (cachedVectorSource) return cachedVectorSource;

    // QGIS2Web variable name (confirmed from layers.js)
    if (typeof jsonSource_geo_2 !== "undefined") {
      return (cachedVectorSource = jsonSource_geo_2);
    }

    // Fallback: get from map layers
    if (window.map?.getLayers) {
      for (const layer of window.map.getLayers().getArray()) {
        if (layer instanceof ol.layer.Vector) {
          const src = layer.getSource();
          if (src) return (cachedVectorSource = src);
        }
      }
    }
    return null;
  }

  async function ensureVectorSource(maxRetries = 20, interval = 300) {
    return new Promise((resolve) => {
      let tries = 0;
      const check = () => {
        const src = findVectorSource();
        if (src) return resolve(src);
        if (++tries >= maxRetries) return resolve(null);
        setTimeout(check, interval);
      };
      check();
    });
  }
  /* ---------------------- MAP UPDATER ---------------------- */
  async function updateMap(lotData) {
    lots = lotData;
    filteredLots = [...lots];

    const colors = {
      Available: "rgba(0,255,0,0.7)",           // Green
      Pending: "rgba(0,200,0,0.8)",             // Green
      "On Process": "rgba(0,0,255,0.7)",        // Blue
      "Pending Reservation": "rgba(0,0,200,0.7)", // Blue
      Reserved: "rgba(255,255,0,0.8)",          // Yellow
      "Burial On Process": "rgba(255,215,0,0.8)", // Yellow
      Occupied: "rgba(255,0,0,0.8)",            // Red
      Rejected: "rgba(0,255,0,0.7)"             // Green
    };


    const src = await ensureVectorSource();
    if (!src) return console.warn("No vector source found.");

    src.getFeatures().forEach((f) => {
      const id = f.get("lotId") || f.get("id") || f.get("LotID") || f.get("LOT_ID");
      const lot = lots.find((l) => String(l.lotId) === String(id));

      if (!lot) return;

      const status = normalizeStatus(lot.status);

      // Attach key data to feature
      f.setProperties({
        lotId: lot.lotId,
        status,
        userId: lot.userId || ""
      });

      // Apply color style
      f.setStyle(
        new ol.style.Style({
          stroke: new ol.style.Stroke({ color: "#333", width: 1 }),
          fill: new ol.style.Fill({
            color: colors[status] || "rgba(180,180,180,0.6)"
          }),
          text: new ol.style.Text({
            text: lot.lotNumber ? `Lot ${lot.lotNumber}` : "",
            font: "12px Calibri,sans-serif",
            fill: new ol.style.Fill({ color: "#000" }),
            stroke: new ol.style.Stroke({ color: "#fff", width: 2 }),
          }),
        })
      );
    });

    // Force map refresh
    if (typeof lyr_geo_2 !== "undefined") {
      lyr_geo_2.changed();
    }

    refreshLotList();
  }


  async function loadLots() {
    try {
      const res = await fetch(endpoints.get);
      const data = await res.json();
      if (!data.success) throw new Error(data.message);
      await updateMap(data.data);
    } catch (err) {
      console.error("Load error:", err);
      alert("Failed to load lot data.");
    }
  }

  const navItems = document.querySelectorAll('.nav-item');
  const currentPath = window.location.pathname.split('/').pop();

  navItems.forEach(item => {
    item.classList.remove('active');
    if (item.getAttribute('href') === currentPath || (currentPath === 'adminDashboard.php' && item.getAttribute('href') === 'adminDashboard.php')) {
      item.classList.add('active');
    }
  });


  function attachLogoutHandlers() {
    const logoutLinks = document.querySelectorAll('#logoutLinkDesktop, #logoutLinkMobile');

    if (logoutLinks.length === 0) {
      return;
    }

    logoutLinks.forEach(link => {
      link.addEventListener('click', function (event) {
        event.preventDefault();
        const confirmed = confirm('Are you sure you want to log out?');
        if (confirmed) {
          const redirectPath = link.getAttribute('href') && link.getAttribute('href') !== '#'
            ? link.getAttribute('href')
            : '../../frontend/auth/login/login.php';
          window.location.href = redirectPath;
        }
      });
    });
  }


  setTimeout(attachLogoutHandlers, 200);

  // Fetch data from reservations table
  fetch('/stJohnCmsApp/cms.api/fetchReservations.php')
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {

      if (data.success) {
        // Get all counts from the response
        const totalReservations = data.totalCount;
        const todayReservations = data.todayCount;
        const weekReservations = data.weekCount;

        // console.log('Total Reservations:', totalReservations);
        // console.log('Today\'s Reservations:', todayReservations);
        // console.log('This Week\'s Reservations:', weekReservations);
        // console.log('Today\'s Date:', data.today);
        // console.log('Week Range:', data.weekRange);

        // Update all counters
        updateReservationCounters(totalReservations, todayReservations, weekReservations);

      }
    })
    .catch(error => {
      // Handle fetch errors silently
    });

  // Function to update reservation metrics
  function updateReservationCounters(totalCount, todayCount, weekCount) {
    // Update total reservations
    const totalReservationsElem = document.getElementById('total-reservations');
    if (totalReservationsElem) {
      totalReservationsElem.textContent = totalCount;
    }

    // Update today's reservations
    const todayReservationsElem = document.getElementById('today-reservations');
    if (todayReservationsElem) {
      todayReservationsElem.textContent = todayCount;
    }

    // Update this week's reservations
    const weekReservationsElem = document.getElementById('week-reservations');
    if (weekReservationsElem) {
      weekReservationsElem.textContent = weekCount;
    }

    // Alternative selectors for today
    const possibleTodaySelectors = [
      '#reservations-today',
      '#daily-reservations',
      '.today-count',
      '#todayCount'
    ];

    // Alternative selectors for week
    const possibleWeekSelectors = [
      '#reservations-week',
      '#weekly-reservations',
      '.week-count',
      '#weekCount',
      '#this-week-reservations'
    ];

    possibleTodaySelectors.forEach(selector => {
      const element = document.querySelector(selector);
      if (element) {
        element.textContent = todayCount;
      }
    });

    possibleWeekSelectors.forEach(selector => {
      const element = document.querySelector(selector);
      if (element) {
        element.textContent = weekCount;
      }
    });
  }

  // Fetch data from appointments table
  fetch('/stJohnCmsApp/cms.api/fetchAppointments.php')
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        if (data.data.length > 0) {

          // Count appointments by status enum
          let scheduledCount = 0;
          let completedCount = 0;
          let cancelledCount = 0;
          let emptyStatusCount = 0;

          data.data.forEach((appointment) => {
            const status = (appointment.status || '').toLowerCase().trim();
            const statusId = parseInt(appointment.statusId) || 0;

            // Count email messages by status (only email messages are fetched)
            if (status === 'scheduled' || status === 'pending' || (status === '' && statusId === 0)) {
              scheduledCount++;
            } else if (status === 'completed' || status === 'done') {
              completedCount++;
            } else if (status === 'cancelled') {
              cancelledCount++;
            } else if (status === '') {
              // Treat empty status as pending/scheduled
              scheduledCount++;
            }
          });

          // Update the dashboard counts
          updateAppointmentStatusCounts(scheduledCount, completedCount, cancelledCount);

        } else {
          // Update with 0 counts if no appointments found
          updateAppointmentStatusCounts(0, 0, 0);
        }
      }
    })
    .catch(error => {
      // Handle fetch errors silently
    });

  // Function to update appointment status counts on dashboard
  function updateAppointmentStatusCounts(scheduledCount, completedCount, cancelledCount) {
    // Update scheduled appointment count
    const scheduledElement = document.getElementById('scheduled-appointment-count');
    if (scheduledElement) {
      scheduledElement.textContent = scheduledCount;
    }

    // Update cancelled appointment count
    const cancelledElement = document.getElementById('cancelled-appointment-count');
    if (cancelledElement) {
      cancelledElement.textContent = cancelledCount;
    }

    // Update completed appointment count
    const completedElement = document.getElementById('completed-appointment-count');
    if (completedElement) {
      completedElement.textContent = completedCount;
    }
  }

  // Fetch maintenance request counts
  fetch('/stJohnCmsApp/cms.api/fetchMaintenanceRequests.php?action=count_by_status')
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        updateMaintenanceStatusCounts(data.data.pending, data.data.in_progress, data.data.completed);
      } else {
        // Update with 0 counts if no maintenance requests found
        updateMaintenanceStatusCounts(0, 0, 0);
      }
    })
    .catch(error => {
      // Handle fetch errors silently and update with 0 counts
      updateMaintenanceStatusCounts(0, 0, 0);
    });

  // Function to update maintenance request status counts on dashboard
  function updateMaintenanceStatusCounts(pendingCount, inProgressCount, completedCount) {
    // Update pending maintenance count
    const pendingElement = document.getElementById('pending-maintenance-count');
    if (pendingElement) {
      pendingElement.textContent = pendingCount;
    }

    // Update in progress maintenance count
    const inProgressElement = document.getElementById('inprogress-maintenance-count');
    if (inProgressElement) {
      inProgressElement.textContent = inProgressCount;
    }

    // Update completed maintenance count
    const completedElement = document.getElementById('completed-maintenance-count');
    if (completedElement) {
      completedElement.textContent = completedCount;
    }
  }

  // Fetch user data from users table
  fetch('/stJohnCmsApp/cms.api/fetchUsers.php')
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        // Get all counts from the response
        const totalUsers = data.totalCount;
        const activeUsers = data.activeCount; // Status = 'Active'
        const clientCount = data.clientCount;
        const todayNewUsers = data.todayCount;
        const active24hCount = data.active24hCount || 0; // Active in last 24 hours

        // console.log("total users: " + totalUsers);

        // Update user-related counters
        updateUserCounters(totalUsers, activeUsers, clientCount, todayNewUsers, active24hCount);
      } else {
        // Update with 0 counts if fetch fails
        updateUserCounters(0, 0, 0, 0, 0);
      }
    })
    .catch(error => {
      // Handle fetch errors silently and update with 0 counts
      updateUserCounters(0, 0, 0, 0, 0);
    });

  // Function to update user-related counts on dashboard
  function updateUserCounters(totalUsers, activeUsers, clientCount, todayNewUsers, active24hCount) {
    // Update registered clients count
    const registeredClientsElement = document.getElementById('registered-clients-count');
    if (registeredClientsElement) {
      registeredClientsElement.textContent = clientCount;
    }

    // Update active users count (24h) - users who logged in within last 24 hours
    const activeUsersElement = document.getElementById('active-users-count');
    if (activeUsersElement) {
      activeUsersElement.textContent = active24hCount || 0;
    }

    // Update pending approvals count (using a default value for now)
    const pendingApprovalsElement = document.getElementById('pending-approvals-count');
    if (pendingApprovalsElement) {
      // This could be enhanced to get actual pending approvals count
      pendingApprovalsElement.textContent = '0';
    }
  }

  // Fetch dashboard data (financial and lot statistics)
  fetch('/stJohnCmsApp/cms.api/adminDashboardData.php')
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        updateFinancialData(data.data.financial);
        updateLotStatistics(data.data.lotStats);
      }
    })
    .catch(error => {
      console.error('Error fetching dashboard data:', error);
    });

  // Function to update financial data
  function updateFinancialData(financial) {
    const weeklyEarningElement = document.getElementById('weekly-earning');
    if (weeklyEarningElement) {
      weeklyEarningElement.textContent = '₱' + numberWithCommas(financial.weeklyEarning || 0);
    }

    const lastWeekEarningElement = document.getElementById('last-week-earning');
    if (lastWeekEarningElement) {
      lastWeekEarningElement.textContent = '₱' + numberWithCommas(financial.lastWeekEarning || 0);
    }

    const outstandingBalancesElement = document.getElementById('outstanding-balances');
    if (outstandingBalancesElement) {
      outstandingBalancesElement.textContent = '₱' + numberWithCommas(financial.outstandingBalances || 0);
    }
  }

  // Function to update lot statistics
  function updateLotStatistics(lotStats) {
    const availableLotsElement = document.getElementById('available-lots');
    if (availableLotsElement) {
      availableLotsElement.textContent = lotStats.availableLots;
    }

    const reservedLotsElement = document.getElementById('reserved-lots');
    if (reservedLotsElement) {
      reservedLotsElement.textContent = lotStats.reservedLots;
    }

    const occupiedLotsElement = document.getElementById('occupied-lots');
    if (occupiedLotsElement) {
      occupiedLotsElement.textContent = lotStats.occupiedLots;
    }
  }

  // Helper function to format numbers with commas
  function numberWithCommas(x) {
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
  }

  // Fetch recent audit logs for Recent Activity card
  fetch('/stJohnCmsApp/cms.api/fetchAuditLogs.php')
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success && data.recentActivities) {
        updateRecentActivity(data.recentActivities);
      } else {
        // Show default message if no activities found
        updateRecentActivity([]);
      }
    })
    .catch(error => {
      // Handle fetch errors silently and show default message
      updateRecentActivity([]);
    });

  // Function to update recent activity display
  function updateRecentActivity(activities) {
    const contentElement = document.getElementById('recent-activity-content');
    const timeElement = document.getElementById('last-activity-time');

    if (!contentElement || !timeElement) {
      return;
    }

    if (activities.length === 0) {
      contentElement.innerHTML = '<p class="m-0 text-muted"><i class="fas fa-info-circle"></i> No recent activities</p>';
      timeElement.textContent = 'No recent activity';
      return;
    }

    let activityHtml = '';
    let latestTime = 'No activity';

    activities.slice(0, 2).forEach((activity, index) => {
      // Map action types to appropriate icons
      let icon = 'fas fa-circle';
      switch (activity.actionType?.toLowerCase()) {
        case 'login':
          icon = 'fas fa-sign-in-alt';
          break;
        case 'create':
        case 'add':
          icon = 'fas fa-plus';
          break;
        case 'update':
        case 'edit':
          icon = 'fas fa-edit';
          break;
        case 'delete':
          icon = 'fas fa-trash';
          break;
        case 'view':
          icon = 'fas fa-eye';
          break;
        default:
          icon = 'fas fa-circle';
      }

      // Create a short description
      let shortDesc = activity.description || `${activity.actionType} in ${activity.module}`;
      if (shortDesc.length > 30) {
        shortDesc = shortDesc.substring(0, 30) + '...';
      }

      activityHtml += `<p class="m-0"><i class="${icon}"></i> ${shortDesc}</p>`;

      if (index === 0) {
        latestTime = `Last activity: ${activity.timeAgo}`;
      }
    });

    contentElement.innerHTML = activityHtml;
    timeElement.textContent = latestTime;
  }


});
