function validarLogin() {
    var email = document.getElementById('email').value.trim();
    var contrasena = document.getElementById('contrasena').value.trim();

    if(email === "" || contrasena === "") {
        alert("Por favor, rellene todos los campos obligatorios.");
        return false;
    }
    return true;
}