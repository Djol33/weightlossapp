let form = document.querySelector("#addMeal")
form.addEventListener("submit", function(e){
    let nameOfFood = document.querySelector("#namirnica")
    let id = resp.filter((a,b)=>a.naziv == nameOfFood.value);
    console.log(id)
    if(id.length !=1){
        e.preventDefault();
    }
    else{
        nameOfFood.value = id[0].id;
    }



})