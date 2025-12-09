// Initialize Typed.js on the specific element
var typed = new Typed('#typed-text', {
    strings: ["well come "],
    typeSpeed: 10,
    backSpeed: 200,
    backDelay: 1000,
    loop: true
});

// Other existing code
const elements = document.querySelectorAll('.home-section a');
elements.forEach((element, index) => {
    element.style.setProperty('--delay', `calc(0.2s * ${index + 1})`);
});

// Date formatting (only if element exists)
if (document.getElementById("date")) {
    var currentDate = new Date();
    var monthAbbreviations = [
        "Jan", "Feb", "Mar", "Apr", "May", "Jun",
        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
    ];
    var formattedDate = monthAbbreviations[currentDate.getMonth()] + "-" + 
                       currentDate.getDate() + "-" + 
                       currentDate.getFullYear();
    document.getElementById("date").value = formattedDate;
}