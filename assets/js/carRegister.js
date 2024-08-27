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
    
   /*
    const carFeatures = [
                            //testing lang to
        {icon: '🚗', text: 'Chevrolet', link: 'manufacturers/chevrolet.php'},
        {icon: '🚙', text: 'Feature 2', link: 'feature2.php'},
        {icon: '🌊', text: 'Feature 3', link: 'feature3.php'},
        {icon: '🤭', text: 'Feature 4', link: 'feature4.php'},
        {icon: '🤗', text: 'Feature 5', link: 'feature5.php'},
        {icon: '🥰', text: 'Feature 6', link: 'feature6.php'},
        {icon: '💖', text: 'Feature 7', link: 'feature7.php'},
        {icon: '😅', text: 'Feature 8', link: 'feature8.php'},
        {icon: '😘', text: 'Feature 9', link: 'feature9.php'},
        {icon: '😊', text: 'Feature 10', link: 'feature10.php'},
        {icon: '🥵', text: 'Feature 11', link: 'feature11.php'},
        {icon: '😍', text: 'Feature 12', link: 'feature12.php'},
        {icon: '😥', text: 'Feature 13', link: 'feature13.php'},
        {icon: '😭', text: 'Feature 14', link: 'feature14.php'},
        {icon: '🤔', text: 'Feature 144', link: 'feature144.php'},
    ];
     */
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
