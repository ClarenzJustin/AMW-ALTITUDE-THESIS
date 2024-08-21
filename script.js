document.getElementById('registration-form').addEventListener('submit', function(event) {
    event.preventDefault();
    document.getElementById('overlay').style.display = 'block';
    document.getElementById('popup').style.display = 'block';
});

document.getElementById('okButton').addEventListener('click', function() {
    document.getElementById('overlay').style.display = 'none';
    document.getElementById('popup').style.display = 'none';
    window.location.href = 'index.php';
});

//carRegister.php Functions
fetch('/api/explore/v2.1/catalog/datasets/all-vehicles-model/records?limit=20') , {
    method: `GET`
}

.then(response => response.json())
.then(data => {
    const dropdown = document.getElementById('car-dropdown');
    data.forEach(make => {
        const option = document.createElement('option');
        partition.value = make.name;
        option.textContent = make.name;
        dropdown.appendChild(option);
    });
})

.catch(error => console.error('Error Fetching API: ', error));

const carFeatures = [
                        //testing lang to
    {icon: '🚗', text: 'Feature 1', link: 'feature1.php'},
    {icon: '🚙', text: 'Feature 2', link: 'feature2.php'},
];

//dito nagegenarate yung carBox

const container = document.getElementById('regsiter-container');
carFeatures.forEach(feature => {
    const carBox = document.createElement('div');
    carBox.className = 'carBox';
    carBox.innerHTML = `<div class="carBox-icon">${feature.icon}</div><div class="carBox-text">${feature.text}</div>`;
    carBox.onclick = () => window.location.href = feature.link;
    container.appendChild(carBox);
});
