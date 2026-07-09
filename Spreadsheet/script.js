loadTable();

function loadTable(){

fetch("load.php")

.then(res=>res.text())

.then(data=>{

document.getElementById("tbody").innerHTML=data;

attachEvents();

});

}

function attachEvents(){

document.querySelectorAll("[contenteditable]").forEach(cell=>{

cell.addEventListener("focus",function(){

this.dataset.old=this.innerText;

});

cell.addEventListener("blur",function(){

if(this.dataset.old==this.innerText)
return;

saveCell(this);

});

});

}

function saveCell(cell){

let form=new FormData();

form.append("id",cell.dataset.id);

form.append("column",cell.dataset.column);

form.append("value",cell.innerText);

fetch("update.php",{

method:"POST",

body:form

})

.then(res=>res.text())

.then(data=>{

cell.style.background="#b7ffb7";

setTimeout(()=>{

cell.style.background="";

},600);

});

}