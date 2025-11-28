async function charger() {
    const r = await fetch("api/users.php");
    const users = await r.json();
    document.getElementById("users").innerHTML =
        users.map(u => `<li>${u.nom} (${u.email})</li>`).join("");
}
charger();



async function ajouter() {
    const nom = document.getElementById("nom").value;
    const email = document.getElementById("email").value;

    await fetch("api/users.php", {
        method: "POST",
        body: JSON.stringify({ nom, email })
    });

    charger();
}
