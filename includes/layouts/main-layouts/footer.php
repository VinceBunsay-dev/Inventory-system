<div class="ttr-overlay"></div>
		

		<script src="../dashboard/assets/js/jquery.min.js"></script>

        <!-- bootstrap -->
		<script src="../dashboard/assets/vendors/bootstrap/js/popper.min.js"></script>
		<script src="../dashboard/assets/vendors/bootstrap/js/bootstrap.min.js"></script>
		<script src="../dashboard/assets/vendors/bootstrap/js/bootstrap.bundle.js"></script>
		<script src="../dashboard/assets/vendors/bootstrap-select/bootstrap-select.min.js"></script>
		<script src="../dashboard/assets/vendors/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>

        <!-- scroll, button, input, function -->        
		<script src='../dashboard/assets/vendors/scroll/scrollbar.min.js'></script>
		<script src="../dashboard/assets/js/admin.js"></script>
		<script src="../dashboard/assets/vendors/owl-carousel/owl.carousel.js"></script>
		<script src="../dashboard/assets/js/functions.js"></script>

        <!-- data tables -->
		<script src="../dashboard/assets/js/jquery.dataTables.min.js"></script>
		<script src="../dashboard/assets/js/dataTables.bootstrap4.min.js"></script>

        <!-- charts -->
		<script src="../dashboard/assets/js/Chart.js"></script>
		<script src="../dashboard/assets/vendors/chart/chart.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        
        <!-- PRELOADER -->
        <script>
            var loader = document.getElementById("preloader");

            window.addEventListener("load", function() {
                loader.style.display = "none";
            });
        </script>

        <!-- data tables -->
		<script type="text/javascript">
			$(document).ready(function() {
				$('#table').DataTable();
			});

			$(document).ready(function(){
				$('[data-toggle="tooltip"]').tooltip();
			});
		</script>

        <!-- "#table-2" to avoid conflict adding 2 table in 1 page, add new table-# if needded -->
		<script type="text/javascript">
			$(document).ready(function() {
				$('#table-2').DataTable();
			});

			$(document).ready(function(){
				$('[data-toggle="tooltip"]').tooltip();
			});
		</script>


        <!-- PERMSSION (permission.php)-->
        <script>
            // Add event listeners to all master control checkboxes
            var masterCheckboxes = document.querySelectorAll('.master-checkbox');
            masterCheckboxes.forEach(function(masterCheckbox) {
                masterCheckbox.addEventListener('change', function() {
                    // Get the corresponding CRUD operation checkboxes in the same row
                    var tr = this.parentNode.parentNode;
                    var crudCheckboxes = tr.querySelectorAll('input[type="checkbox"]:not(.master-checkbox)');
                    
                    // Check or uncheck all CRUD operation checkboxes based on the master control checkbox state
                    crudCheckboxes.forEach(function(crudCheckbox) {
                        crudCheckbox.checked = masterCheckbox.checked;
                    });
                });
            });

            // Update the existing event listeners for access checkboxes
            var accessCheckboxes = document.querySelectorAll('.access-checkbox');
            accessCheckboxes.forEach(function(accessCheckbox) {
                accessCheckbox.addEventListener('change', function() {
                    // Get the corresponding CRUD operation checkboxes
                    var tr = this.parentNode.parentNode;
                    var crudCheckboxes = tr.querySelectorAll('input[type="checkbox"]:not(.access-checkbox)');
                    
                    // If access checkbox is unchecked, uncheck all CRUD operation checkboxes
                    if (!this.checked) {
                        crudCheckboxes.forEach(function(crudCheckbox) {
                            crudCheckbox.checked = false;
                        });
                        alert('Unchecking the access will remove other operations.');
                    }
                });
            });

            // Update the existing event listeners for CRUD operation checkboxes
            var crudCheckboxes = document.querySelectorAll('input[type="checkbox"]:not(.access-checkbox)');
            crudCheckboxes.forEach(function(crudCheckbox) {
                crudCheckbox.addEventListener('change', function() {
                    // Get the corresponding access checkbox
                    var tr = this.parentNode.parentNode;
                    var accessCheckbox = tr.querySelector('.access-checkbox');
                    
                    // If any CRUD operation checkbox is checked, make sure the access checkbox is also checked
                    if (this.checked) {
                        accessCheckbox.checked = true;
                    }
                });
            });

            var crudCheckboxes = document.querySelectorAll('input[type="checkbox"]:not(.access-checkbox)');
            crudCheckboxes.forEach(function(crudCheckbox) {
            crudCheckbox.addEventListener('change', function() {
                // Get the corresponding row elements
                var tr = this.parentNode.parentNode;
                var accessCheckbox = tr.querySelector('.access-checkbox');
                var createCheckbox = tr.querySelector('input[name^="create"]');
                var readCheckbox = tr.querySelector('input[name^="read"]');
                var updateCheckbox = tr.querySelector('input[name^="update"]');
                var deleteCheckbox = tr.querySelector('input[name^="delete"]');
                var masterCheckbox = tr.querySelector('.master-checkbox');

                // Check the master checkbox if all CRUD checkboxes are checked, uncheck otherwise
                if (accessCheckbox.checked && createCheckbox.checked && readCheckbox.checked && updateCheckbox.checked && deleteCheckbox.checked) {
                    masterCheckbox.checked = true;
                } else {
                    masterCheckbox.checked = false;
                }
            });
        });
        </script>

        <!-- BAR GRAPH (dashboard) -->
        <script>
            // Function to fetch category data from PHP
            function fetchCategoryData() {
                let data;
                try {
                    data = <?php echo json_encode($model->getCategoryData()); ?>;
                } catch (error) {
                    console.error('Error fetching category data:', error);
                    data = {};
                }
                return data;
            }

            // Function to update chart with category data
            function updateChart() {
                // Retrieve category data from PHP
                let categoryData = fetchCategoryData();

                // Prepare data for Chart.js
                let labels = Object.keys(categoryData).filter(category => categoryData[category] > 0);
                let data = labels.map(category => categoryData[category]);
                let backgroundColors = generateRandomColors(labels.length);

                // Update chart data
                myBarChart.data.labels = labels;
                myBarChart.data.datasets[0].data = data;
                myBarChart.data.datasets[0].backgroundColor = backgroundColors;

                // Update the chart
                myBarChart.update();
            }

            // Function to generate random colors
            function generateRandomColors(count) {
                let colors = [];
                for (let i = 0; i < count; i++) {
                    colors.push(`rgba(${Math.floor(Math.random() * 256)}, ${Math.floor(Math.random() * 256)}, ${Math.floor(Math.random() * 256)}, 0.5)`);
                }
                return colors;
            }

            // Chart.js options
            var chartOptions = {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0 // Set precision to 0 to remove decimal places
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Category Overview',
                        font: {
                            size: 16
                        }
                    }
                },
                tooltips: {
                    callbacks: {
                        label: function(context) {
                            return `Count: ${context.parsed.y}`;
                        }
                    }
                }
            };

            // Initial chart setup
            var ctx = document.getElementById('myBarChart').getContext('2d');
            var myBarChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Inventory Counts',
                        data: [],
                        backgroundColor: [],
                        borderWidth: 1
                    }]
                },
                options: chartOptions
            });

            // Initialize chart with category data
            updateChart();

        </script>


        <!-- PIE CHART (index.php) -->
        <script>
            // Function to fetch remark data from PHP
            function fetchRemarkData() {
                let data;
                try {
                    data = <?php echo json_encode($model->getRemarkData()); ?>;
                } catch (error) {
                    console.error('Error fetching remark data:', error);
                    data = {};
                }
                return data;
            }

            // Function to update donut chart with remark data
            function updateDonutChart() {
                // Retrieve remark data from PHP
                let remarkData = fetchRemarkData();

                // Prepare data for Chart.js
                let labels = Object.keys(remarkData).filter(remark => remarkData[remark] > 0);
                let data = labels.map(remark => remarkData[remark]);
                let backgroundColors = generateRandomColors(labels.length);

                // Update chart data
                myPieChart.data.labels = labels;
                myPieChart.data.datasets[0].data = data;
                myPieChart.data.datasets[0].backgroundColor = backgroundColors;

                // Update the chart
                myPieChart.update();
            }

            // Function to generate random colors
            function generateRandomColors(count) {
                let colors = [];
                for (let i = 0; i < count; i++) {
                    colors.push(`rgba(${Math.floor(Math.random() * 256)}, ${Math.floor(Math.random() * 256)}, ${Math.floor(Math.random() * 256)}, 0.5)`);
                }
                return colors;
            }

            // Donut chart options
            var donutChartOptions = {
                plugins: {
                    title: {
                        display: true,
                        text: 'Inventory Remark Overview',
                        font: {
                            size: 16
                        }
                    }
                }
            };

            // Initialize donut chart
            var ctxDonut = document.getElementById('myPieChart').getContext('2d');
            var myPieChart = new Chart(ctxDonut, {
                type: 'doughnut',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Remark Counts',
                        data: [],
                        backgroundColor: [],
                        borderWidth: 1
                    }]
                },
                options: donutChartOptions
            });

            // Initialize chart with remark data
            updateDonutChart();
        </script>
	

        <!-- components (customize.php) -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
        const accordionButtons = document.querySelectorAll('.accordion-button');

            accordionButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    accordionButtons.forEach(btn => btn.classList.remove('active'));
                    
                    // Add active class to the clicked button
                    this.classList.toggle('active');
                });
            });

            // Listen for accordion collapse events
            const accordions = document.querySelectorAll('.accordion-collapse');
            accordions.forEach(accordion => {
                accordion.addEventListener('hidden.bs.collapse', function() {
                    // Remove active class when accordion is collapsed
                    accordionButtons.forEach(btn => btn.classList.remove('active'));
                });
            });
        });
        </script> <!-- components (customize.php) -->

        <!-- update user password (user-view.php) -->
        <script> 
        $('#confirm-password').on('focus', function() {
            $('#confirm-password').on('input', function() {
                if ($('#confirm-password').val() === '') {
                    $('#password-mismatch-message').text('');
                } else if ($('#new-password').val() !== $('#confirm-password').val()) {
                    $('#password-mismatch-message').text('New passwords does not match.');
                } else {
                    $('#password-mismatch-message').text('');
                }
            });
          });
        </script>

        <script>
        // Function to toggle password visibility
        function togglePasswordVisibility(inputId, toggleId) {
            var input = document.getElementById(inputId);
            var toggle = document.getElementById(toggleId);
            if (input.type === "password") {
                input.type = "text";
                toggle.classList.remove("fa-eye");
                toggle.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                toggle.classList.remove("fa-eye-slash");
                toggle.classList.add("fa-eye");
            }
        }

        // Event listeners for toggling password visibility
        document.getElementById("old-password-toggle").addEventListener("click", function() {
            togglePasswordVisibility("old-password", "old-password-toggle");
        });

        document.getElementById("new-password-toggle").addEventListener("click", function() {
            togglePasswordVisibility("new-password", "new-password-toggle");
        });

        document.getElementById("confirm-password-toggle").addEventListener("click", function() {
            togglePasswordVisibility("confirm-password", "confirm-password-toggle");
        });
        </script> <!-- update user password (user-view.php) -->

        <script>
        $(document).ready(function() {
            // Handle master checkbox functionality
            $('input[name="logs-master-checkbox"]').change(function() {
                let checkboxes = $('input[name="delete[]"]');
                checkboxes.prop('checked', $(this).prop('checked'));
            });

            // Handle form submission
            $('#deleteLogs').submit(function(event) {
                if (!confirm('Are you sure you want to delete the selected rows?')) {
                    event.preventDefault(); // Prevent form submission if user cancels
                }
            });
        });
        </script>

        <!-- Checkbox master key for delete button in activity logs (history.php) -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Function to show or hide the delete button based on checkbox selection
                function toggleDeleteButton() {
                    var checkboxes = document.querySelectorAll('input[name="delete[]"]');
                    var deleteButton = document.getElementById('deleteButton');
                    var masterCheckbox = document.querySelector('input[name="logs-master-checkbox"]');

                    var atLeastOneChecked = Array.from(checkboxes).some(checkbox => checkbox.checked) || masterCheckbox.checked;

                    if (atLeastOneChecked) {
                        deleteButton.style.display = 'block';
                    } else {
                        deleteButton.style.display = 'none';
                    }
                }

                // Call the function when a checkbox is clicked
                var checkboxes = document.querySelectorAll('input[name="delete[]"]');
                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', toggleDeleteButton);
                });

                // Add event listener for master checkbox
                var masterCheckbox = document.querySelector('input[name="logs-master-checkbox"]');
                masterCheckbox.addEventListener('change', function() {
                    var checkboxes = document.querySelectorAll('input[name="delete[]"]');
                    checkboxes.forEach(checkbox => checkbox.checked = masterCheckbox.checked);
                    toggleDeleteButton();
                });

                // Initial check to hide delete button if no checkbox is checked
                toggleDeleteButton();
            });
        </script>



        <!-- edit button for inventory no. & property no. in archive (archive.php) -->
        <script>
            $(document).ready(function() {
                // Toggle readonly attribute when "Edit" button is clicked
                $('.edit-btn').click(function() {
                    var inputField = $(this).closest('.input-group').find('input');
                    inputField.prop('readonly', !inputField.prop('readonly'));
                    // Toggle a class to highlight the input field with blue color
                    inputField.toggleClass('highlight-blue');
                });
            });
        </script>

        <script>
            $(document).ready(function() {
                $('#report_type').change(function() {
                    var reportType = $(this).val();
                    if (reportType === 'inventory') {
                        $('#inventory_form').show();
                        $('#assignment_form').hide();
                        $('#category_form').hide();
                        $('#location_form').hide();
                    } else if (reportType === 'assignment') {
                        $('#assignment_form').show();
                        $('#inventory_form').hide();
                        $('#category_form').hide();
                        $('#location_form').hide();
                    } else if (reportType === 'category') {
                        $('#category_form').show();
                        $('#inventory_form').hide();
                        $('#assignment_form').hide();
                        $('#location_form').hide();
                    } else if (reportType === 'location') {
                        $('#location_form').show();
                        $('#inventory_form').hide();
                        $('#assignment_form').hide();
                        $('#category_form').hide();
                    }
                });
            });
        </script>

        <!-- (report.php) -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const pickDatesBtn = document.getElementById('pick-dates-btn');
                const fromDateInput = document.getElementById('from_date');
                const toDateInput = document.getElementById('to_date');

                // Initially hide the From Date and To Date fields
                fromDateInput.style.display = 'none';
                toDateInput.style.display = 'none';

                pickDatesBtn.addEventListener('click', function() {
                    // Show the From Date and To Date fields when Pick Dates button is clicked
                    fromDateInput.style.display = 'inline-block';
                    toDateInput.style.display = 'inline-block';
                });

                const allDatesBtn = document.getElementById('all-dates-btn');
                allDatesBtn.addEventListener('click', function() {
                    // Hide the From Date and To Date fields when All Dates button is clicked
                    fromDateInput.style.display = 'none';
                    toDateInput.style.display = 'none';
                });
            });
        </script>

        <!-- Input in number input (inventory.php) -->
        <script>
            function validateInteger(input) {
            const warningElement = document.getElementById(`${input.id}_warning`);
            // Check if the value is a valid integer
                if (Number.isInteger(Number(input.value)) || input.value === '') {
                    warningElement.style.display = 'none'; // Hide warning if valid
                    input.setCustomValidity(''); // Clear custom validity
                } else {
                    warningElement.style.display = 'block'; // Show warning if invalid
                    input.setCustomValidity('Please enter an integer.'); // Set custom validity message
                }
            }
	    </script>


	</body>

</html>