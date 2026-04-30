 window.addEventListener("load", function(){
    let xhr = new XMLHttpRequest();
    xhr.open("get" , "graph");
    xhr.onreadystatechange = function(){
        if(xhr.status ==200 && xhr.readyState==4){
            let resp  = ((JSON.parse(xhr.responseText)));
            console.log(resp)
            let prot = 0, carb = 0, fat = 0;

            for(let i =0; i<resp['takenToday'].length; i++){
                prot += ((resp["takenToday"][i]["protein"]*resp["takenToday"][i]["weight"])/100);
                carb += ((resp["takenToday"][i]["carbs"]*resp["takenToday"][i]["weight"])/100);
                fat += ((resp["takenToday"][i]["fats"]*resp["takenToday"][i]["weight"])/100);
 

            }
 
            const data = [
                {label: 'Fats', value: fat},
                {label: 'Fats l.', value:(resp["maxNutrition"]["fats"] - fat > 0 ? resp["maxNutrition"]["fats"] - fat : 0)},
                {label: 'Carbs', value: carb},
                {label: 'Carbs L.', value:  (resp["maxNutrition"]["carbs"] - carb > 0?resp["maxNutrition"]["carbs"] - carb:0 )},
                {label: 'Protein', value: prot},
                {label: 'Protein l.', value:  (resp["maxNutrition"]["protein"] - prot>0?resp["maxNutrition"]["protein"] - prot: 0)},
            ];
            let filteredData = data.filter(d => d.value !== 0);
 
            const width = 310;
            const height = 310;
            const margin = 0;
            const radius = Math.min(width, height) / 2 - margin;
            
            // Create SVG element
            const svg = d3.select("#chart")
                .append("svg")
                .attr("width", width)
                .attr("height", height)
                .append("g")
                .attr("transform", `translate(${width / 2}, ${height / 2})`);
                
            
            // Create color scale
            const color = d3.scaleOrdinal()
                .domain(data.map(d => d.label))
                .range(["#0a5c01","#8bff52", "#f5b000","#ededed","#fff25f" , "#99ff99"]);
            
            // Compute the position of each group on the pie
            const pie = d3.pie()
                .sort(null)
                .value(d => d.value);
            const data_ready = pie(filteredData);
            
            // Shape helper to build arcs
            const arc = d3.arc()
                .innerRadius(radius * 0.5)         // This is the size of the donut hole
                .outerRadius(radius * 0.9);
            
            // Build the pie chart
            svg.selectAll('path')
                .data(data_ready)
                .join('path')
                .attr('d', arc)
                .attr('fill', d => color(d.data.label))
                .attr("stroke", "white")
                .style("stroke-width", "2px")
                .style("opacity", 0.7);
            
            // Add labels
            svg.selectAll('text')
                .data(data_ready)
                .join('text')
                .text(d => d.data.label)
                .attr("transform", d => `translate(${arc.centroid(d)})`)
                .style("text-anchor", "middle")
                .style("font-size", 15);
            



        }
    }
    xhr.send();
}

// Data for the donut chart
 

// Set dimensions and radius

 )
