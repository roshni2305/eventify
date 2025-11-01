
/*FILE: js/script.js*/

// Shared JS for simple interactions and validation


// Set year in footers
document.addEventListener('DOMContentLoaded', ()=>{
const y = new Date().getFullYear();
const e1 = document.getElementById('year');
const e2 = document.getElementById('year2');
const e3 = document.getElementById('year3');
if(e1) e1.textContent = y;
if(e2) e2.textContent = y;
if(e3) e3.textContent = y;


// Attach validation if contact form present
const form = document.getElementById('contactForm');
if(form) form.addEventListener('submit', handleContactSubmit);
});


function toggleMobileNav(){
const nav = document.querySelector('.main-nav');
if(!nav) return;
if(nav.style.display === 'block') nav.style.display = '';
else nav.style.display = 'block';
}


// Validation logic for contact form
function handleContactSubmit(e){
e.preventDefault();
const name = document.getElementById('name');
const email = document.getElementById('email');
const phone = document.getElementById('phone');
const message = document.getElementById('message');


let ok = true;


// Name
const nameError = document.getElementById('nameError');
if(!name.value.trim() || name.value.trim().length < 2){
nameError.textContent = 'Please enter your name (at least 2 characters)';
ok = false;
} else nameError.textContent = '';
}