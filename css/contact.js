// script.js

// Simulate loading a map for demonstration purposes
document.addEventListener("DOMContentLoaded", function() {
    const mapDiv = document.getElementById("map");
    mapDiv.innerHTML = "<p>Loading map...</p>";

    setTimeout(() => {
        // Replace with actual map integration (e.g., Google Maps API)
        mapDiv.innerHTML = `
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3913.735154573421!2d77.79671281428343!3d9.455940993211154!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b00a0b6c8d7d4db%3A0x54669d739ea15671!2sBus%20Stand%2C%20Sivakasi%2C%20Tamil%20Nadu%20626001!5e0!3m2!1sen!2sin!4v1695635831602!5m2!1sen!2sin"
                width="100%"
                height="300"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
            ></iframe>
        `;
    }, 2000);
});
