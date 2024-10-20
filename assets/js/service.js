function openPopup(serviceTitle) {
    const popup = document.getElementById('servicePopup');
    const dimmedBackground = document.querySelector('.service-dimmed-background');

    popup.classList.remove('hidden');
    dimmedBackground.classList.remove('hidden');
}

function openShopPopup(serviceTitle) {
    const popup = document.getElementById('servicePopup');
    const dimmedBackground = document.querySelector('.service-dimmed-background');
    const popupServiceDesc = document.getElementById('popupServiceDesc');

    popupServiceDesc.textContent = serviceTitle;
    popup.classList.remove('hidden');
    dimmedBackground.classList.remove('hidden');
}

function closePopup() {
    const popup = document.getElementById('servicePopup');
    const dimmedBackground = document.getElementById('dimmedBackground');

    popup.classList.add('hidden');
    dimmedBackground.classList.add('hidden');
}

window.addEventListener('click', function (event) {
    const popup = document.getElementById('servicePopup');
    const dimmedBackground = document.getElementById('dimmedBackground');

    if (
        !popup.contains(event.target) && 
        !event.target.closest('.service-card')
    ) {
        closePopup();
    }
});

document.querySelector('.service-dimmed-background').addEventListener('click', function () {
    const popup = document.getElementById('servicePopup');
    popup.classList.add('hidden');
    this.classList.add('hidden');
});


