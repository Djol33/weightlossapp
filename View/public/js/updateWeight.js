let clickUpdateWeight = document.querySelector("#updateWeight");
clickUpdateWeight.addEventListener("click", function(){
    let h3 = document.createElement("h3");
    h3.id = "title"
    h3.innerHTML = "Unesite Novu Kilažu"
    let overlay = document.createElement("div")
    overlay.id = "overlay";
    let divwrap = document.createElement("div")
    divwrap.id = "wrapoverlay";
    divwrap.classList.add("weightchange")
    let body = document.querySelector("body");
   
    let form = document.createElement("form")
    form.id = "updateWeight";
    form.method = "POST"
    form.action = "updateWeight";

    //input type weight
    let inpNumb = document.createElement("input")
    inpNumb.type="number";
    inpNumb.id = "weight"
    inpNumb.name = "weight"

    let btnHolder = document.createElement("div")
    btnHolder.id = "btnHolder"
    let close = document.createElement("button")
    close.innerText = "ODUSTANI"
    close.id = "close"
    close.addEventListener("click", function(){
        overlay.remove();
    })



    let inpSubmit = document.createElement("input")
    inpSubmit.type="submit";
    inpSubmit.id = "submit";
    inpSubmit.value="POTVRDI"

    btnHolder.appendChild(inpSubmit)
    btnHolder.appendChild(close);
    form.appendChild(inpNumb)
    form.appendChild(btnHolder)
    divwrap.appendChild(h3)
    divwrap.appendChild(form)
    overlay.appendChild(divwrap);
    body.appendChild(overlay);


})

let addImage = document.querySelector("#addImage");
addImage.addEventListener("click", function(){
    let overlay = document.createElement("div")
    overlay.id = "overlay";
    let divwrap = document.createElement("div")
    divwrap.id = "wrapoverlay";
    let body = document.querySelector("body");
    let form = document.createElement("form")
    form.id = "slika";
    form.method = 'POST';
    form.enctype="multipart/form-data";
    form.action = "test";
    let inpimg = document.createElement("input");
    inpimg.type="file";
    inpimg.setAttribute("multiple", "multiple")
    inpimg.setAttribute("name", "images[]");
    inpimg.id="images";
    let inpsub = document.createElement("input")
    inpsub.id="submit";
    inpsub.type="submit";
    form.appendChild(inpimg);
    form.appendChild(inpsub)

    divwrap.appendChild(form)
    overlay.appendChild(divwrap)
    body.appendChild(overlay);

})
/*

{
       
    let margin = { top: 20, right: 30, bottom: 60, left: 60 };
    let width = 800 - margin.left - margin.right;
    let height = 400 - margin.top - margin.bottom;

    // Create the SVG element
    let svg = d3.select("#weeklyCalorie")
        .append("svg")
        .attr("width", width + margin.left + margin.right)
        .attr("height", height + margin.top + margin.bottom)
        .append("g")
        .attr("transform", `translate(${margin.left},${margin.top})`);

        let dani =[];
        // Set up the scales
    weeklyData.forEach(element => {
        dani.push(element.dan)
    });

    let x = d3.scaleBand()
        .domain(dani)
        .range([0, width])
        .padding(0.1);
        console.log(x)
        let kalorije =[]
        weeklyData.forEach(element => {
            kalorije.push(element.kalorije)
        });
        let y = d3.scaleLinear()
        .domain([0, d3.max(kalorije, d => d || 0)])
        .nice()
        .range([height, 0]);

    // Function to create path for rounded top bars
    function roundedRect(x, y, width, height, radius) {
        if (height === 0) {
            return "";
        }
        return `M${x},${y + radius}
                a${radius},${radius} 0 0 1 ${radius},-${radius}
                h${width - 2 * radius}
                a${radius},${radius} 0 0 1 ${radius},${radius}
                v${height - radius}
                h-${width}
                z`;
    }
    console.log(kalorije)

    // Add bars to the chart with rounded tops for non-zero calories
    svg.selectAll(".bar")
        .data(kalorije)
        .enter()
        .append("path")
        .attr("class", "bar")
        .attr("d", d => d > 0 
            ? roundedRect(x(d ), y(d), x.bandwidth(), height - y(d ), 10)
            : `M${x(d.dan)},${y(d.kalorije)}h${x.bandwidth()}v${height - y(d.kalorije)}h-${x.bandwidth()}z`)
        .attr("fill", d => d.kalorije > 0 ? "#69b3a2": "#69b3a2");

    // Add x-axis
    svg.append("g")
        .attr("transform", `translate(0,${height})`)
        .call(d3.axisBottom(x))
        .selectAll("text")
        .attr("transform", "rotate(-45)")
        .style("text-anchor", "end");

    // Add y-axis
    svg.append("g")
        .call(d3.axisLeft(y));

    // Adding x-axis label
    svg.append("text")
        .attr("transform", `translate(${width / 2}, ${height + margin.bottom  })`)
        .style("text-anchor", "middle")
        .text("Dan");

    // Adding y-axis label
    svg.append("text")
        .attr("transform", "rotate(-90)")
        .attr("y", 0 - margin.left)
        .attr("x", 0 - (height / 2))
        .attr("dy", "1em")
        .style("text-anchor", "middle")
        .text("Kalorije");
}
*/