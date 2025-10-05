



// All doctors page: toggle filter button 
const specialityBtn = document.getElementById('special-list');

function filterBtn() {
    specialityBtn.classList.toggle('hidden')
}


// Hide all flash message 

const flashMessage = document.querySelector('.flash-message')

if(flashMessage) {
    setTimeout(function() {
        flashMessage.classList.add('hidden');
    }, 5000)
}