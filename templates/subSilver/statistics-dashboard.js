(function () {
	'use strict';
	var text = window.ForumStatsText || {};
	function localized(key) {
		return typeof text[key] === 'string' ? text[key] : '';
	}
	function localizedFormat(key, value) {
		return localized(key).replace('%s', value);
	}

	function cleanText(element) {
		return element ? (element.textContent || '').replace(/\s+/g, ' ').replace(/^\s+|\s+$/g, '') : '';
	}

	function chartLabel(cell) {
		if (!cell) return localized('Stats_generic_data');
		var label = cleanText(cell);
		if (label) return label;
		var image = cell.querySelector('img[alt], svg[aria-label], svg title');
		return image ? (image.getAttribute('alt') || image.getAttribute('aria-label') || cleanText(image)) : '';
	}

	function directCells(row) {
		return Array.prototype.slice.call(row.cells || []);
	}

	function cloneCellContent(cell) {
		var clone = cell.cloneNode(true);
		var tables = clone.querySelectorAll('table');
		for (var i = tables.length - 1; i >= 0; i--) tables[i].parentNode.removeChild(tables[i]);
		return clone;
	}

	function cellHasLegacyBar(cell) {
		return !!cell.querySelector('table');
	}

	function legacyBarWidth(cells) {
		for (var i = 0; i < cells.length; i++) {
			var tables = cells[i].querySelectorAll('table[width]');
			for (var j = 0; j < tables.length; j++) {
				var width = tables[j].getAttribute('width') || '';
				if (/^\d+(?:\.\d+)?%$/.test(width)) {
					return Math.max(0, Math.min(100, parseFloat(width)));
				}
			}
		}
		return null;
	}

	function numericValue(value) {
		var match = String(value || '').replace(/\s/g, '').replace(',', '.').match(/^-?\d+(?:\.\d+)?%?$/);
		return match ? parseFloat(match[0]) : null;
	}

	function appendCellValue(parent, cell) {
		var content = cloneCellContent(cell);
		while (content.firstChild) parent.appendChild(content.firstChild);
	}

	function isRankHeader(value) {
		return /rank|pozycj/i.test(value || '');
	}

	function isGraphHeader(value) {
		return /wykres|graph/i.test(value || '');
	}

	function createMetric(label, cell) {
		var metric = document.createElement('span');
		metric.className = 'forum-stats-metric';
		var caption = document.createElement('small');
		caption.textContent = label || localized('Stats_generic_data');
		var value = document.createElement('strong');
		appendCellValue(value, cell);
		metric.appendChild(caption);
		metric.appendChild(value);
		return metric;
	}

	function titleForTable(table, rows) {
		if (!rows.length) return '';
		var firstCells = directCells(rows[0]);
		if (!firstCells.length) return '';
		if (firstCells.length === 1 || rows[0].querySelector('.catHead, .cattitle')) {
			return cleanText(firstCells[0]);
		}
		return '';
	}

	function makeMonthChart(card, year, headers, cells) {
		var monthValues = [];
		var max = 0;
		for (var i = 1; i < cells.length; i++) {
			var value = numericValue(cleanText(cells[i])) || 0;
			monthValues.push(value);
			if (value > max) max = value;
		}

		var title = document.createElement('div');
		title.className = 'forum-stats-month-year';
		title.textContent = year;
		card.appendChild(title);

		var chart = document.createElement('div');
		chart.className = 'forum-stats-month-chart';
		chart.setAttribute('role', 'img');
		chart.setAttribute('aria-label', localizedFormat('Stats_month_activity_aria', year));
		for (var monthIndex = 0; monthIndex < monthValues.length; monthIndex++) {
			var column = document.createElement('div');
			column.className = 'forum-stats-month-column';
			var value = monthValues[monthIndex];
			var bar = document.createElement('span');
			bar.className = 'forum-stats-month-bar';
			bar.style.height = (max ? Math.max(value ? 5 : 0, (value / max) * 100) : 0) + '%';
			bar.title = (headers[monthIndex + 1] || '') + ': ' + value;
			var number = document.createElement('small');
			number.textContent = value;
			var month = document.createElement('small');
			month.textContent = headers[monthIndex + 1] || '';
			column.appendChild(number);
			column.appendChild(bar);
			column.appendChild(month);
			chart.appendChild(column);
		}
		card.appendChild(chart);
	}

	function convertStatisticsTable(table, fallbackTitle) {
		var rows = Array.prototype.slice.call(table.rows || []);
		if (!rows.length) return;

		var tableTitle = titleForTable(table, rows) || fallbackTitle || localized('Stats_generic_title');
		var titleRowIndex = -1;
		var firstCells = directCells(rows[0]);
		if (firstCells.length === 1 || rows[0].querySelector('.catHead, .cattitle')) titleRowIndex = 0;
		var headerIndex = -1;
		for (var rowIndex = titleRowIndex + 1; rowIndex < rows.length; rowIndex++) {
			if (rows[rowIndex].querySelector('th')) {
				headerIndex = rowIndex;
				break;
			}
		}
		var headers = headerIndex >= 0 ? directCells(rows[headerIndex]).map(cleanText) : [];
		var startIndex = headerIndex >= 0 ? headerIndex + 1 : Math.max(0, titleRowIndex + 1);
		var output = document.createElement('div');
		output.className = 'forum-stats-visual';
		var heading = document.createElement('h3');
		heading.className = 'forum-stats-module-title';
		heading.textContent = tableTitle;
		output.appendChild(heading);

		var candidateRows = [];
		for (var dataIndex = startIndex; dataIndex < rows.length; dataIndex++) {
			var row = rows[dataIndex];
			var cells = directCells(row);
			if (!cells.length) continue;
			if (cells.some(function (cell) { return cell.tagName.toLowerCase() === 'th'; })) {
				var sectionName = cleanText(row);
				if (sectionName) candidateRows.push({ heading: sectionName });
				continue;
			}
			if (cells.length === 1 && cells[0].getAttribute('colspan')) continue;
			candidateRows.push({ cells: cells });
		}

		var monthRows = candidateRows.filter(function (entry) { return !!entry.cells && entry.cells.length === 13; });
		if (headers.length === 13 && monthRows.length) {
			var monthGrid = document.createElement('div');
			monthGrid.className = 'forum-stats-month-grid';
			for (var monthRow = 0; monthRow < monthRows.length; monthRow++) {
				var monthCard = document.createElement('article');
				monthCard.className = 'forum-stats-month-card';
				makeMonthChart(monthCard, cleanText(monthRows[monthRow].cells[0]), headers, monthRows[monthRow].cells);
				monthGrid.appendChild(monthCard);
			}
			output.appendChild(monthGrid);
			table.parentNode.replaceChild(output, table);
			return;
		}

		var prepared = [];
		var maxNumeric = 0;
		for (var rowNumber = 0; rowNumber < candidateRows.length; rowNumber++) {
			var entry = candidateRows[rowNumber];
			if (entry.heading) {
				prepared.push(entry);
				continue;
			}
			var rowCells = entry.cells;
			var rankIndex = -1;
			var graphIndex = -1;
			for (var cellIndex = 0; cellIndex < rowCells.length; cellIndex++) {
				if (isRankHeader(headers[cellIndex])) rankIndex = cellIndex;
				if (isGraphHeader(headers[cellIndex]) || (cellHasLegacyBar(rowCells[cellIndex]) && !cleanText(rowCells[cellIndex]))) graphIndex = cellIndex;
			}
			var labelIndex = -1;
			for (var anchorIndex = 0; anchorIndex < rowCells.length; anchorIndex++) {
				if (anchorIndex !== graphIndex && rowCells[anchorIndex].querySelector('a')) {
					labelIndex = anchorIndex;
					break;
				}
			}
			if (labelIndex < 0) {
				for (var textIndex = 0; textIndex < rowCells.length; textIndex++) {
					var textValue = cleanText(rowCells[textIndex]);
					if (textIndex !== graphIndex && textIndex !== rankIndex && textValue && numericValue(textValue) === null) {
						labelIndex = textIndex;
						break;
					}
				}
			}
			if (labelIndex < 0) {
				for (var fallbackIndex = 0; fallbackIndex < rowCells.length; fallbackIndex++) {
					if (fallbackIndex !== graphIndex && fallbackIndex !== rankIndex) { labelIndex = fallbackIndex; break; }
				}
			}

			var metricIndex = -1;
			var metricValue = null;
			var metricLabel = '';
			var rowMax = 0;
			for (var scanIndex = 0; scanIndex < rowCells.length; scanIndex++) {
				if (scanIndex === labelIndex || scanIndex === rankIndex || scanIndex === graphIndex) continue;
				var value = numericValue(cleanText(rowCells[scanIndex]));
				if (value !== null && metricIndex < 0) {
					rowMax = value;
					metricValue = value;
					metricIndex = scanIndex;
					metricLabel = headers[scanIndex] || localized('Stats_generic_number');
				}
			}
			if (rowMax > maxNumeric) maxNumeric = rowMax;
			prepared.push({ cells: rowCells, labelIndex: labelIndex, rankIndex: rankIndex, graphIndex: graphIndex, metricIndex: metricIndex, metricValue: metricValue, metricLabel: metricLabel, legacyWidth: legacyBarWidth(rowCells) });
		}

		var list = document.createElement('div');
		list.className = 'forum-stats-items';
		for (var itemIndex = 0; itemIndex < prepared.length; itemIndex++) {
			var itemData = prepared[itemIndex];
			if (itemData.heading) {
				var divider = document.createElement('h4');
				divider.className = 'forum-stats-subheading';
				divider.textContent = itemData.heading;
				list.appendChild(divider);
				continue;
			}
			var item = document.createElement('article');
			item.className = 'forum-stats-item';
			var cells = itemData.cells;
			if (itemData.rankIndex >= 0) {
				var rank = document.createElement('span');
				rank.className = 'forum-stats-rank';
				appendCellValue(rank, cells[itemData.rankIndex]);
				item.appendChild(rank);
			}
			var body = document.createElement('div');
			body.className = 'forum-stats-item-body';
			var itemHeading = document.createElement('div');
			itemHeading.className = 'forum-stats-item-heading';
			var iconCell = -1;
			for (var imageIndex = 0; imageIndex < cells.length; imageIndex++) {
				if (imageIndex !== itemData.graphIndex && cells[imageIndex].querySelector('img, svg')) { iconCell = imageIndex; break; }
			}
			if (iconCell >= 0 && iconCell !== itemData.labelIndex) {
				var icon = document.createElement('span');
				icon.className = 'forum-stats-item-icon';
				appendCellValue(icon, cells[iconCell]);
				itemHeading.appendChild(icon);
			}
			var label = document.createElement('strong');
			label.className = 'forum-stats-item-label';
			if (itemData.labelIndex >= 0) appendCellValue(label, cells[itemData.labelIndex]);
			else label.textContent = localized('Stats_generic_statistic');
			itemHeading.appendChild(label);
			body.appendChild(itemHeading);

			var metrics = document.createElement('div');
			metrics.className = 'forum-stats-metrics';
			for (var valueIndex = 0; valueIndex < cells.length; valueIndex++) {
				if (valueIndex === itemData.labelIndex || valueIndex === itemData.rankIndex || valueIndex === itemData.graphIndex || valueIndex === iconCell) continue;
				if (!cleanText(cells[valueIndex]) && !cells[valueIndex].querySelector('img, svg')) continue;
				metrics.appendChild(createMetric(headers[valueIndex] || localized('Stats_generic_value'), cells[valueIndex]));
			}
			if (metrics.childNodes.length) body.appendChild(metrics);

			var barWidth = itemData.legacyWidth;
			if (barWidth === null && itemData.metricIndex >= 0 && maxNumeric > 0) barWidth = Math.max(itemData.metricValue ? 3 : 0, (itemData.metricValue / maxNumeric) * 100);
			if (barWidth === null) {
				for (var pctIndex = 0; pctIndex < cells.length; pctIndex++) {
					var percent = cleanText(cells[pctIndex]).match(/(\d+(?:[,.]\d+)?)\s*%/);
					if (percent) { barWidth = Math.max(0, Math.min(100, parseFloat(percent[1].replace(',', '.')))); break; }
				}
			}
			if (barWidth !== null) {
				var track = document.createElement('div');
				track.className = 'forum-stats-bar-track';
				var fill = document.createElement('span');
				fill.style.width = Math.max(0, Math.min(100, barWidth)) + '%';
				track.appendChild(fill);
				body.appendChild(track);
			}
			item.appendChild(body);
			list.appendChild(item);
		}
		var chartRows = prepared.filter(function (entry) { return !!entry.cells && entry.metricValue !== null; });
		if (window.Chartist && chartRows.length > 1) {
			var chart = document.createElement('div');
			chart.className = 'forum-stats-module-chart ct-chart';
			chart.setAttribute('role', 'img');
			chart.setAttribute('aria-label', localizedFormat('Stats_comparison_chart_aria', tableTitle));
			chart.style.height = Math.min(420, chartRows.length * 34 + 42) + 'px';
			output.appendChild(chart);
			new Chartist.Bar(chart, {
				labels: chartRows.map(function (entry) { return chartLabel(entry.cells[entry.labelIndex]); }),
				series: [chartRows.map(function (entry) { return entry.metricValue; })]
			}, {
				horizontalBars: true,
				reverseData: true,
				seriesBarDistance: 9,
				chartPadding: { top: 8, right: 16, bottom: 0, left: 0 },
				axisY: { offset: 112, labelInterpolationFnc: function (label) { return label.length > 24 ? label.substr(0, 21) + '\u2026' : label; } },
				axisX: { onlyInteger: true, low: 0, scaleMinSpace: 36 }
			});
		}
		if (!list.childNodes.length) {
			var empty = document.createElement('p');
			empty.className = 'forum-stats-empty';
			empty.textContent = localized('Stats_no_data_to_display');
			list.appendChild(empty);
		}
		output.appendChild(list);
		table.parentNode.replaceChild(output, table);
	}

	function upgradeStatisticsModules() {
		var sections = document.querySelectorAll('.forum-stats-module');
		for (var sectionIndex = 0; sectionIndex < sections.length; sectionIndex++) {
			var section = sections[sectionIndex];
			var tables = [];
			for (var childIndex = 0; childIndex < section.children.length; childIndex++) {
				var child = section.children[childIndex];
				if (child.tagName.toLowerCase() === 'table' && child.classList.contains('forumline')) tables.push(child);
			}
			if (!tables.length) tables = Array.prototype.slice.call(section.querySelectorAll('table.forumline'));
			for (var tableIndex = 0; tableIndex < tables.length; tableIndex++) {
				if (!tables[tableIndex].parentNode) continue;
				convertStatisticsTable(tables[tableIndex], localized('Stats_generic_title'));
			}
		}
	}

	function initDashboardCharts() {
		var data = window.ForumStatsData;
		if (!data || !window.Chartist) return;

		var trend = document.getElementById('forum-stats-trend');
		if (trend) {
			var labelStep = parseInt(data.label_step, 10) || 1;
			var hasActivity = false;
			for (var seriesIndex = 0; seriesIndex < data.series.length; seriesIndex++) {
				for (var pointIndex = 0; pointIndex < data.series[seriesIndex].length; pointIndex++) {
					if (data.series[seriesIndex][pointIndex] > 0) hasActivity = true;
				}
			}
			if (hasActivity) {
				new Chartist.Line(trend, { labels: data.labels, series: data.series }, {
					fullWidth: true,
					low: 0,
					lineSmooth: Chartist.Interpolation.simple({ divisor: 3 }),
					chartPadding: { top: 12, right: 18, bottom: 0, left: 0 },
					axisX: {
						showGrid: false,
						offset: 28,
						labelInterpolationFnc: function (value, index) {
							return (index % labelStep === 0 || index === data.labels.length - 1) ? value : '';
						}
					},
					axisY: { onlyInteger: true, offset: 42, scaleMinSpace: 34 }
				});
			} else {
				trend.textContent = localized('Stats_no_activity_period');
			}
		}

		var gender = document.getElementById('forum-stats-gender');
		if (gender) {
			var genderTotal = 0;
			for (var genderIndex = 0; genderIndex < data.gender.length; genderIndex++) genderTotal += data.gender[genderIndex];
			if (genderTotal > 0) {
				new Chartist.Pie(gender, { series: data.gender }, { donut: true, donutWidth: 28, showLabel: false, chartPadding: 8 });
			} else {
				gender.textContent = localized('Stats_no_data');
			}
		}

		var counts = data.gender || [];
		var legend = document.querySelectorAll('.forum-stats-gender-legend [data-gender-index]');
		for (var i = 0; i < legend.length; i++) {
			var index = parseInt(legend[i].getAttribute('data-gender-index'), 10);
			if (!isNaN(index) && typeof counts[index] !== 'undefined') legend[i].appendChild(document.createTextNode(' (' + counts[index] + ')'));
		}
	}

	function initialize() {
		upgradeStatisticsModules();
		initDashboardCharts();
	}

	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initialize);
	else initialize();
}());
