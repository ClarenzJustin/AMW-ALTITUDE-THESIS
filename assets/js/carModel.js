/**
 * To be fixed
 * API should only fetch models from user defined manufacturer
 * user defined manufacturer should be fetched from local storage from carRegister.php
 */


const apiUrl = "https://public.opendatasoft.com/api/records/1.0/search/?dataset=all-vehicles-model&q=&rows=50";

function fetchCarModels() {
    fetch(apiUrl)
        .then(response => response.json())
        .then(data => {
            displayCarModels(data.records);
        })
        .catch(error => console.error('Error fetching data:', error));
}

function displayCarModels(models) {
    const modelList = document.getElementById('model-list');
    modelList.innerHTML = "";  

    models.forEach(record => {
        const model = record.fields.model || "Unknown Model";
        const li = document.createElement('li');
        li.innerHTML = `${model}`;
        modelList.appendChild(li);
    });
}

function filterModels() {
    const searchInput = document.getElementById('search-bar').value.toLowerCase();
    const modelList = document.getElementById('model-list');
    const models = modelList.getElementsByTagName('li');

    for (let i = 0; i < models.length; i++) {
        const model = models[i].innerText.toLowerCase();
        if (model.includes(searchInput)) {
            models[i].style.display = "";
        } else {
            models[i].style.display = "none";
        }
    }
}

window.onload = function() {
    fetchCarModels(); 
};
