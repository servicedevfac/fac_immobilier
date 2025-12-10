var map = L.map('map').setView([7.539989, -5.54708], 6); // Coordonnées de la Côte d'Ivoire

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

// Liste des lieux à Yamoussoukro
var lieux = [
    { nom: "Yamoussoukro", lat: 6.8276, lng: -5.2893, info: "Capitale politique de la Côte d'Ivoire" },
    { nom: "Kami", lat: 6.8736, lng: -5.3121, info: "Localité connue pour son monastère" },
    { nom: "Abongo", lat: 6.8145, lng: -5.2612, info: "Village proche de Yamoussoukro" },
    { nom: "Abidjan", lat:  5.3453, lng: -4.0244, info: "Capitale economique de la Côte d'Ivoire" },
    { nom: "Angorankoi", lat: 5.360342460140796, lng:  -3.966951317728058, info: "Village de cocody" },
    { nom: "bingerville", lat: 5.349241195090821, lng: -3.860887437744689 , info: "Ville de la côte d'Ivoire" }
];

// Ajouter des marqueurs pour chaque lieu
lieux.forEach(lieu => {
    L.marker([lieu.lat, lieu.lng])
        .addTo(map)
        .bindPopup(`<b>${lieu.nom}</b><br>${lieu.info}`);
});