document.getElementById("gastoForm").addEventListener("submit", function(e) {
    let monto = document.getElementById("monto").value;

    if (monto <= 0) {
        alert("El monto debe ser mayor a cero.");
        e.preventDefault();
    }
});
