let resp = null;
function getFoodList(inp = ""){
    let xhr = new XMLHttpRequest();
 
    console.log(inp);
    xhr.open("GET", "lista_namirnica?food_name="+inp, true);
    xhr.onreadystatechange = function(){
        if(xhr.DONE && xhr.status==200){
            let response = JSON.parse( xhr.responseText);
            resp = response;
            let datalist = document.querySelector("#lista_hrane");
            datalist.innerHTML="";
            response.forEach(element => {
                let opt = document.createElement("option");
                opt.setAttribute("data-id", element.id)
                //opt.value = element.id;
                opt.innerText = element.naziv;
                datalist.appendChild(opt);
                
            });
        }
    }
    xhr.send();
}

getFoodList()


let inp_namirnica = document.querySelector("#namirnica");
inp_namirnica.addEventListener("input", function(){
 
    getFoodList(this.value);
})