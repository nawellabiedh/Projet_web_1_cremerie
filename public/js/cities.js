/**
 *
 * Fetch with the method POST by getting the cities (JSON)
 * @param {string} provinceId
 * @return {Promise<Object>} 
 */
async function getCities(provinceId) {
    try {        
        const result = await fetch("/api/cities", {
            method: "POST",
            body: JSON.stringify({ province_id: provinceId }),
            headers: { "Content-Type": "application/json" }
        });
        if (!result.ok) {
            throw new Error(`Erreur lors de la récupération des villes. HTTP: ${result.status}`);
        }
        const cities = await result.json();
        return cities
    } catch (error) {
        console.error(error)
        alert("Erreur de réseau. Impossible de mettre à jour la liste des villes.")
        return {city_ids: []}
    }
}

/* Main point */
function main(){
    const provinceSelect = document.querySelector("#province")
    const citySelect = document.querySelector("#city")
    
    provinceSelect.addEventListener("change", async () => {
        const provinceId = provinceSelect.value
        const cities = await getCities(provinceId)
        const cityList = cities.city_ids.map(String);

        citySelect.querySelectorAll("option").forEach((option) => {
            if (cityList.includes(option.value)) {
                option.hidden = false
            } else {
                option.hidden = true
                option.selected = false
            }
        })
    })
}

main()