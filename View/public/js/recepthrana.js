let namirnice;
function getFoodList(inp = ""){
    let xhr = new XMLHttpRequest();
 
 
    xhr.open("GET", "lista_namirnica?food_name="+inp, true);
    xhr.onreadystatechange = function(){
        if(xhr.DONE && xhr.status==200){
            let namirnice =  JSON.parse( xhr.responseText);
         
            let datalist = document.querySelector("#listahrane");
            datalist.innerHTML="";
            namirnice.forEach(element => {
                let opt = document.createElement("option");
                opt.setAttribute("value", element.naziv)

                opt.innerText = element.id;
                datalist.appendChild(opt);
                
            });
        }
    }
    xhr.send();
}

getFoodList()

let form = document.querySelector("#recipe-form")
form.addEventListener("submit", function(e){
 

/*
   //console.log(formPodaci);
    fetch("dodajrecept",{
        method:"POST"
    }).then(res=>console.log(res))*/
})