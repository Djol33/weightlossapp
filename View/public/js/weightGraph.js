 {

// Set the dimensions and margins of the graph const margin = { top: 20, right: 30, bottom: 50, left: 60 },
const margin = { top: 10, right: 10, bottom: 40, left: 30 },
      width = 300 - margin.left - margin.right,
      height = 300 - margin.top - margin.bottom;

// Append the SVG object to the body of the page
const svg = d3.select("#chart")
  .append("svg")
    .attr("width", width + margin.left + margin.right)
    .attr("height", height + margin.top + margin.bottom)
  .append("g")
    .attr("transform", `translate(${margin.left},${margin.top})`);

// Parse the date / time from your specific format
const parseDate = d3.timeParse("%Y%m%d%H%M%S");

// Format the data
data.forEach(d => {
    d.date = parseDate(d.created_at.toString());
    d.weight = +d.weight;
});

// Set the ranges
const x = d3.scaleTime()
    .domain(d3.extent(data, d => d.date))
    .range([0, width]);

const y = d3.scaleLinear()
    .domain([d3.min(data, d => d.weight) - 1, d3.max(data, d => d.weight) + 1])
    .range([height, 0]);

// Add the X Axis
svg.append("g")
    .attr("transform", `translate(0,${height})`)
    .call(d3.axisBottom(x).ticks(d3.timeDay.every(4)).tickFormat(d3.timeFormat("%b %d")))
    .selectAll("text")
    .attr("transform", "rotate(-45)")
    .style("text-anchor", "end");

// Add the Y Axis
svg.append("g")
    .call(d3.axisLeft(y));

// Add the line
svg.append("path")
    .datum(data)
    .attr("fill", "none")
    .attr("stroke", "#0a5c01")
    .attr("stroke-width", 1.5)
    .attr("d", d3.line()
        .x(d => x(d.date))
        .y(d => y(d.weight))
    );

// Add points
svg.selectAll("dot")
    .data(data)
  .enter().append("circle")
    .attr("cx", d => x(d.date))
    .attr("cy", d => y(d.weight))
    .attr("r", 1)
    .attr("fill", "#0a5c01");
 }