//confirmation de mots de passe 
//verification si les deux mots de passe sont identiques
var mdp1 = document.querySelector('.mdp1');
var mdp2 = document.querySelector('.mdp2');
mdp2.onkeyup = function(){
    //evenement lorsque on ecrit dans le champs : confirmation de mots de passe
     message_error = document.querySelector('.message_error');
    if(mdp1.value != mdp2.value){
        message_error.innerText = "les mots de passes ne sont pas identiques";
        message_error.style.color = "red";
    }else{
        message_error.innerText = "les mots de passes sont identiques";
        message_error.style.color = "green";
    }
}