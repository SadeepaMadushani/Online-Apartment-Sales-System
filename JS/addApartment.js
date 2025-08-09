function Submit(){

    alert("New Apartment Details are Submited");
}

//function Update()
//{
//    alert("Update Successfully");
//}


function Update()
{
    let text = "If you want to update";
    if (confirm(text) == true){
        text = "Update Successfully";
    }
    else{
        test = "Your Canceled!";
    }

    document.getElementById("update").innerHTML = text;
}




