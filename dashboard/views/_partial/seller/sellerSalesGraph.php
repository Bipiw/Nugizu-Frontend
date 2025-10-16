<div id="monthlysalesearnings--js" class="sales-graph"></div>

<!-- load Google AJAX API -->
<script type="text/javascript">
	var $salesKey = <?php echo json_encode(array_keys($dashboardInfo['sales_earnings_chart_data'])); ?>;
	var $salesVal = <?php echo json_encode(array_values($dashboardInfo['sales_earnings_chart_data'])); ?>;
	var allData = <?php echo json_encode($dashboardInfo['sales_earnings_chart_data']); ?>;

	// 1. Populate the select dynamically with full month names
	var $monthSelect = $('#monthSelector');
	$monthSelect.append($('<option>', {
		value: '',
		text: '<?php echo labels::getLabel('LBL_ALL_MONTHS', $siteLangId) ?>'
	})); // default option for all months
	$.each(Object.keys(allData), function(index, monthKey) {
		var parts = monthKey.split('-');
		var monthAbbr = parts[0];
		var yearSuffix = parts[1];
		var date = new Date(Date.parse(monthAbbr + " 1, 20" + yearSuffix));
		var fullMonth = date.toLocaleString('<?php echo strtolower(CommonHelper::getLangCode()) ?>', {
			month: 'long'
		});
		$monthSelect.append($('<option>', {
			value: monthKey,
			text: fullMonth
		}));
	});

	// 2. Function to filter data by month (if empty, return all)
	function filterMonth(data, month) {
		var labels = [];
		var values = [];

		$.each(data, function(key, value) {
			if (!month || key === month) {
				labels.push(key);
				values.push(value);
			}
		});

		// If only one point, add empty labels on both sides to center it
		if (labels.length === 1) {
			labels = ["", labels[0], ""]; // add empty labels
			values = [0, values[0], 0]; // add 0 values for padding
		}

		return {
			labels: labels,
			values: values
		};
	}

	// 3. Initialize chart with all months
	var initialMonthData = filterMonth(allData, '');
	var chart = new Chartist.Line('#monthlysalesearnings--js', {
		labels: initialMonthData.labels,
		series: [initialMonthData.values]
	}, {
		fullWidth: true,
		showArea: true,
		chartPadding: {
			right: 40
		}
	});

	var seq = 0,
		delays = 80,
		durations = 500;

	chart.on('created', function() {
		seq = 0;
	});
	chart.on('draw', function(data) {
		seq++;
		if (data.type === 'line') {
			data.element.animate({
				opacity: {
					begin: seq * delays + 1000,
					dur: durations,
					from: 0,
					to: 1
				}
			});
		} else if (data.type === 'label' && data.axis === 'x') {
			data.element.animate({
				y: {
					begin: seq * delays,
					dur: durations,
					from: data.y + 100,
					to: data.y,
					easing: 'easeOutQuart'
				}
			});
		} else if (data.type === 'label' && data.axis === 'y') {
			data.element.animate({
				x: {
					begin: seq * delays,
					dur: durations,
					from: data.x - 100,
					to: data.x,
					easing: 'easeOutQuart'
				}
			});
		} else if (data.type === 'point') {
			data.element.animate({
				x1: {
					begin: seq * delays,
					dur: durations,
					from: data.x - 10,
					to: data.x,
					easing: 'easeOutQuart'
				},
				x2: {
					begin: seq * delays,
					dur: durations,
					from: data.x - 10,
					to: data.x,
					easing: 'easeOutQuart'
				},
				opacity: {
					begin: seq * delays,
					dur: durations,
					from: 0,
					to: 1,
					easing: 'easeOutQuart'
				}
			});
		} else if (data.type === 'grid') {
			var pos1Animation = {
				begin: seq * delays,
				dur: durations,
				from: data[data.axis.units.pos + '1'] - 30,
				to: data[data.axis.units.pos + '1'],
				easing: 'easeOutQuart'
			};
			var pos2Animation = {
				begin: seq * delays,
				dur: durations,
				from: data[data.axis.units.pos + '2'] - 100,
				to: data[data.axis.units.pos + '2'],
				easing: 'easeOutQuart'
			};
			var animations = {};
			animations[data.axis.units.pos + '1'] = pos1Animation;
			animations[data.axis.units.pos + '2'] = pos2Animation;
			animations['opacity'] = {
				begin: seq * delays,
				dur: durations,
				from: 0,
				to: 1,
				easing: 'easeOutQuart'
			};
			data.element.animate(animations);
		}
	});

	// 4. Update chart when month changes
	$monthSelect.on('change', function() {
		var selectedMonth = $(this).val(); // empty string for all months
		var filteredData = filterMonth(allData, selectedMonth);
		chart.update({
			labels: filteredData.labels,
			series: [filteredData.values]
		});
	});
</script>