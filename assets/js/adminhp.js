function toggleDropdown() {
    const dropdown = document.getElementById("dropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
}

const sidebar = document.getElementById("sidebar");
const sidebarToggle = document.getElementById("sidebarToggle");

sidebarToggle.addEventListener("click", () => {
    sidebar.classList.toggle("expanded");
});

const searchInput = document.getElementById("searchInput");
searchInput.addEventListener("input", function () {
    const query = searchInput.value.toLowerCase();
    filterTable(query);
});

function filterTable(query) {
    const rows = document.querySelectorAll("#appointmentsTable tbody tr");
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? "" : "none";
    });
}
