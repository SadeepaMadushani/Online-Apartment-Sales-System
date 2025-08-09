function check()
{
    var input=document.getElementById("uname").value ;
    input = input.trim();

    if(input.length >= 5){
        document.getElementById("check0").style.color ="green";
    }else{
        document.getElementById("check0").style.color = "red";
    }

}
