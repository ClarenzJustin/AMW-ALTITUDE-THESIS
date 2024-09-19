//for debugging purposes DO NOT REMOVE unless project is finished
console.log('carRegister.js loaded');

document.addEventListener('DOMContentLoaded', function() {
    fetch('https://public.opendatasoft.com/api/explore/v2.1/catalog/datasets/all-vehicles-model/records?limit=20' , {
        method: `GET`
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('response not ok');
        }
        return response.json();
    })
    
    .then(data => {
        console.log('Parsed JSON:', data);
        const records = data.results;
        const dropdown = document.getElementById('car-dropdown');
        if (Array.isArray(records)) {
            const uniqueMakes = new Set();

            records.forEach(record => {
                const make = record.make;
                if(make && !uniqueMakes.has(make)) {
                    const option = document.createElement('option');
                    option.value = make;
                    option.textContent = make;
                    dropdown.appendChild(option);
                    uniqueMakes.add(make);

                    // generate carBox
                    const carBox = document.createElement('div');
                    carBox.className = 'carBox';
                    carBox.innerHTML = `<div class="carBox-icon">🚗</div><div class="carBox-text">${make}</div>`;
                    carBox.onclick = () => window.location.href = `manufacturers/${make.toLowerCase()}.php`;
                    container.appendChild(carBox);
                    console.log('carBox added:', carBox);
                }
            });
        } else {
            console.error('Expected an array in API response');
        }
    })
    
    .catch(error => console.error('Error Fetching API: ', error));

    //dito igegenarate yung carBox
    const container = document.getElementById('register-container');
    if (container) {
        console.log('Container found:', container);
        carFeatures.forEach(feature => {
            const carBox = document.createElement('div');
            carBox.className = 'carBox';
            carBox.innerHTML = `<div class="carBox-icon">${feature.icon}</div><div class="carBox-text">${feature.text}</div>`;
            carBox.onclick = () => window.location.href = feature.link;
            container.appendChild(carBox);
            console.log('CarBox added:', carBox);
        });
    } else {
        console.error('Container not found!');
    }
       
});
