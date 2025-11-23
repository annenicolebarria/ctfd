# TODO: Add Yearly Filter to Analysis Report

- [ ] Add view selector (Monthly/Yearly) in the HTML form next to month selector.
- [ ] Modify PHP to handle 'view' GET parameter, default to 'monthly'.
- [ ] Create fetch_site_year_data_avg function to fetch and average data per month for the year.
- [ ] Create fetch_site_year_data_raw function to fetch raw soil moisture data for the year.
- [ ] Update data fetching logic to use yearly functions when view is 'yearly'.
- [ ] Adjust JavaScript to handle yearly data: labels as months, data aggregated per month.
- [ ] Update interpretation functions if needed for yearly trends (e.g., monthly trends).
- [ ] Test the page with yearly view to ensure charts and data display correctly.
