
const gen = document.getElementById("gen");
const lab = document.getElementById("lab");

gen.onclick = function () {


let randomNum;
let randomNum1;
let randomNum2;
let max = 6;
let min = 1;

randomNum = Math.trunc ( Math.random() * max ) + min;
randomNum1 = Math.trunc ( Math.random() * max ) + min;
randomNum2 = Math.trunc ( Math.random() * max ) + min;

lab1.textContent = randomNum;
lab2.textContent = randomNum1;
lab3.textContent = randomNum2;

}