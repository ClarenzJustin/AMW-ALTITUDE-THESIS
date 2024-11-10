const jsonFilePath = '../database/vehicle-list.json';

async function fetchCarData() {
    try {
        const response = await fetch(jsonFilePath);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        const data = await response.json();
        data.sort((a, b) => a.brand.localeCompare(b.brand));
        data.forEach(car => {
            car.models.sort((a, b) => a.localeCompare(b));
        });

        return data;
    } catch (error) {
        console.error('Error fetching car data:', error);
        alert('Failed to load car data. Please try again.');
        return [];
    }
}

async function populateCarManufacturers() {
    const carData = await fetchCarData();
    const carManufacturerSelect = document.getElementById('carManufacturer');
    const manufacturers = [...new Set(carData.map(car => car.brand))];

    manufacturers.forEach(manufacturer => {
        const option = document.createElement('option');
        option.value = manufacturer;
        option.textContent = manufacturer;
        carManufacturerSelect.appendChild(option);
    });
}

async function populateCarModels() {
    const carData = await fetchCarData();
    const selectedManufacturer = document.getElementById('carManufacturer').value;
    const carModelSelect = document.getElementById('carModel');

    carModelSelect.innerHTML = '<option value="">Select Model</option>';

    if (selectedManufacturer) {
        const selectedBrand = carData.find(car => car.brand === selectedManufacturer);
        if (selectedBrand) {
            selectedBrand.models.forEach(model => {
                const option = document.createElement('option');
                option.value = model;
                option.textContent = model;
                carModelSelect.appendChild(option);
            });
        }
    }
}

document.getElementById('carManufacturer').addEventListener('change', populateCarModels);

populateCarManufacturers();

document.getElementById('carRegisterForm').addEventListener('submit', async function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    const yearModel = parseInt(document.getElementById('yearModel').value);
    if (yearModel < 1990 || yearModel > 2025) {
        alert('Please enter a year model between 1990 and 2025.');
        return;
    }

    if (
        !formData.get('carManufacturer') || !formData.get('carModel') ||
        !formData.get('fuelType') || !formData.get('yearModel') || 
        !formData.get('plateNumber')
    ) {
        alert('Please fill all the fields.');
        return;
    }

    try {
        const response = await fetch('../core/carReg.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.text();

        if (response.ok) {
            alert(result || 'Car registered successfully!');
            window.location.href = 'homepage.php';
        } else {
            alert('Failed to register car. Please try again.');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    }
});
