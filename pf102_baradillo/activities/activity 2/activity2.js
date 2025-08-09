// let fullname = "Carlos Nath Baradillo";
// let age = "21"
// let isStudent = true;

// document.getElementById("p1").textContent = (`My name is ${fullname}`);
// document.getElementById("p2").textContent = (`I am ${age} years old`);
// document.getElementById("p3").textContent = (`Enrolled: ${isStudent}`);

//1.
    const myText =  document.getElementById("myText");
    const mySubmit =  document.getElementById("mySubmit");
    const result =  document.getElementById("result");


    mySubmit.onclick = function() {

    
        let  age;

        age = myText.value;

        age = Number (age);
    

     if(age >= 18 && age <= 80 ) {
           result.textContent = "You are old enough to enter this website";
         }

        else if(age >= 80) {
            result.textContent = "You are too old for this website";
         }

        else {
            result.textContent = "You must 18 above to enter this website";
         }


    }

// alert();
// window.prompt();
//