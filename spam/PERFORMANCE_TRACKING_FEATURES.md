# Performance Tracking Features

## Overview
This document describes the performance tracking features implemented for the Natura System product management. These features allow administrators to track user performance, order completion, and job order performance with detailed analytics and reporting.

## Features Implemented

### 1. Performance Tracker (`/admin/performance-tracker`)
- **Real-time Performance Monitoring**: Track orders and job orders in real-time
- **User Performance Statistics**: See which users are making the most orders and their spending patterns
- **Date Range Filtering**: Filter performance data by custom date ranges
- **Search Functionality**: Search through orders and job orders by various criteria
- **Sorting Options**: Sort data by different columns (date, amount, status, etc.)
- **Top Performers**: Display top 10 users by order count and revenue
- **Daily Performance Chart**: Visual representation of daily performance trends

### 2. Performance Report (`/admin/performance-report`)
- **Comprehensive Analytics**: Detailed performance analysis with multiple metrics
- **Order Status Breakdown**: Visual pie charts showing order status distribution
- **Job Order Status Breakdown**: Visual representation of job order status distribution
- **Top Performing Users**: Detailed table of top users with rankings and statistics
- **Daily Trends Analysis**: Line charts showing daily performance trends
- **Monthly Comparison**: Bar charts comparing monthly performance
- **User Filtering**: Filter reports by specific users
- **Export Functionality**: Export reports (ready for PDF generation)

### 3. Dashboard Integration
- **Performance Tracker Card**: Added to admin dashboard for quick access
- **Navigation Menu**: Added performance tracking links to the main navigation
- **Quick Access**: Easy navigation between tracker and report views

## Key Metrics Tracked

### Order Performance
- Total number of orders
- Total revenue generated
- Average order value
- Order status breakdown (Pending, Paid, Delivered, etc.)
- Customer performance rankings
- Daily order trends

### Job Order Performance
- Total number of job orders
- Job order status breakdown
- Creator performance rankings
- Daily job order trends
- Monthly job order comparisons

### User Performance
- Order count per user
- Total spending per user
- Average order value per user
- Last order date
- Performance rankings

## Technical Implementation

### Models Updated
- **User Model**: Added `jobOrders()` relationship for tracking job order creators

### New Livewire Components
- **PerformanceTracker**: Main performance tracking interface
- **PerformanceReport**: Comprehensive reporting interface

### Views Created
- `resources/views/livewire/admin/performance-tracker.blade.php`
- `resources/views/livewire/admin/performance-report.blade.php`

### Routes Added
- `GET /admin/performance-tracker` - Performance Tracker
- `GET /admin/performance-report` - Performance Report

## Usage Instructions

### Accessing Performance Features
1. Log in as an administrator
2. Navigate to the admin dashboard
3. Click on "Performance Tracker" card or use the navigation menu
4. Use the filters to customize your view
5. Switch between "Orders Performance" and "Job Orders Performance" tabs

### Generating Reports
1. Navigate to "Performance Report" from the navigation or tracker page
2. Select date range and report type
3. Optionally filter by specific user
4. View comprehensive analytics and charts
5. Use "Export Report" button for future PDF generation

### Key Features
- **Real-time Updates**: Data updates automatically when filters change
- **Responsive Design**: Works on desktop and mobile devices
- **Interactive Charts**: Click and hover for detailed information
- **Search and Filter**: Find specific orders or users quickly
- **Performance Rankings**: See top performers with medal indicators

## Future Enhancements
- PDF report generation
- Email report scheduling
- Advanced filtering options
- Performance alerts and notifications
- Custom date range presets
- Data export to CSV/Excel

## Dependencies
- Laravel Livewire
- Chart.js for visualizations
- Bootstrap for styling
- Carbon for date handling
- Spatie Laravel Permission for role management

