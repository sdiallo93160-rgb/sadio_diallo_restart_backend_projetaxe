 <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bridgerton</title>
</head>
<body>
     <div id="la-chronique-des-bridgerton"> 

            <script> //fetch = récupérer des données sur la saison 4 et json pour structurer les données
               async function fetchSeason4() {
                    return fetch("https://api.themoviedb.org/3/tv/91239/season/4?api_key=3b3fa752ae8a78d1dd6dc689b64971ea&language=en-US")
                    //pour gérer les réponses
                    .then(response => response.json()) 
                }

                async function displaySeason4() {
                    const data = await fetchSeason4();
                    //données de l'API 
  document.getElementById("la-chronique-des-bridgerton").innerHTML = `
    <h1>${data.name}</h1>
    <img src="https://image.tmdb.org/t/p/w500${data.poster_path}" alt="${data.name}">
    <p><strong>Résumé :</strong> ${data.overview}</p>
    <p><strong>Épisodes :</strong> ${data.episodes.length}</p>
    <p><strong>Date de sortie :</strong> ${data.air_date}</p>
    <p><strong>Note :</strong> ${data.vote_average}</p>
`;
} //appel de l'API
              displaySeason4();
            </script>
            </body>