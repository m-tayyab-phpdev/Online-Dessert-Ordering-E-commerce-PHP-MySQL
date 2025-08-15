           <?php
            include_once 'header.php';
            ?>
           <div id="layoutSidenav_content">
               <main>
                   <div class="container-fluid px-4">
                       <h4 class="mt-4">Sales Report</h4>
                       <div class="card mb-4">
                           <div class="card-header d-flex justify-content-between align-items-center">
                               <span><i class="fas fa-chart-line me-1"></i>Sales Report</span>
                               <select id="salesFilter" class="form-select w-auto">
                                   <option value="daily">Today</option>
                                   <option value="weekly">Last 7 Days</option>
                                   <option value="monthly">Last 30 Days</option>
                               </select>
                           </div>
                           <div class="card-body" id="salesReportResult">
                               <!-- Sales result will load here -->
                           </div>
                       </div>

                   </div>
               </main>
           </div>
           <script>
               $(document).ready(function() {
                   loadSalesReport('daily'); // Default

                   $('#salesFilter').change(function() {
                       let filter = $(this).val();
                       loadSalesReport(filter);
                   });

                   function loadSalesReport(filter) {
                       $.ajax({
                           url: 'php/load_sales_report.php',
                           method: 'POST',
                           data: {
                               filter: filter
                           },
                           success: function(response) {
                               $('#salesReportResult').html(response);
                           }
                       });
                   }
               });
           </script>

           <?php
            include_once 'footer.php';
            ?>