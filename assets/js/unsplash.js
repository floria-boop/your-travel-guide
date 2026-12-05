const unsplashAccessKey = "aMo6qvlJJeKVUYFPuO2K5oAiT0VJUyhX8JGKetdq_cI";
const imageGallery = document.getElementById("image-gallery");

function fetchImages(location) {
  document.getElementById("location-name").innerText = location; // Set the heading
  fetch(
    `https://api.unsplash.com/search/photos?query=${location}&per_page=5&orientation=landscape&client_id=${unsplashAccessKey}`
  )
    .then((response) => response.json())
    .then((data) => {
      imageGallery.innerHTML = ""; // Clear previous images
      data.results.slice(0, 4).forEach((photo) => {
        // Only show 4 images
        const imgElement = document.createElement("img");
        imgElement.src = photo.urls.regular;
        imgElement.alt = location;
        imageGallery.appendChild(imgElement);
      });
    })
    .catch((error) => console.error("Error fetching images:", error));
}
window.fetchImages = fetchImages;

//-----------------------------------------------

async function fetchActivities(location) {
  let openTripMapKey =
    "5ae2e3f221c38a28845f05b62c2b4852ed7c00a8ff119774ee4fc47b"; // Your API Key
  let openWeatherKey = "YOUR_OPENWEATHER_API_KEY"; // Your OpenWeather API Key
  let geoCodeUrl = `https://api.openweathermap.org/geo/1.0/direct?q=${location}&limit=1&appid=${openWeatherKey}`;

  try {
    console.log(`Fetching coordinates for ${location}...`);
    let geoResponse = await fetch(geoCodeUrl);
    let geoData = await geoResponse.json();

    if (!geoData.length) {
      console.error("❌ Location not found.");
      document.getElementById("activitiesContainer").innerHTML =
        "<p>❌ Location not found.</p>";
      return;
    }

    let lat = geoData[0].lat;
    let lon = geoData[0].lon;
    console.log(`✅ Coordinates found: Lat ${lat}, Lon ${lon}`);

    // Fetch Activities from OpenTripMap
    let activitiesUrl = `https://api.opentripmap.com/0.1/en/places/radius?radius=10000&lon=${lon}&lat=${lat}&kinds=interesting_places,adventure,entertainment,amusements,water,sport&limit=5&apikey=${openTripMapKey}`;
    console.log("Fetching activities...");

    let response = await fetch(activitiesUrl);
    let data = await response.json();
    console.log("📡 API Response:", data);

    let activitiesContainer = document.getElementById("activitiesContainer");
    activitiesContainer.innerHTML = ""; // Clear previous content

    if (!data.features || !data.features.length) {
      activitiesContainer.innerHTML = "<p>⚠️ No activities found.</p>";
      return;
    }

    // Display Activities
    data.features.forEach((activity) => {
      let activityName = activity.properties.name || "Unknown Activity";
      let activityLink = activity.properties.xid
        ? `https://opentripmap.com/en/card/${activity.properties.xid}`
        : "#";

      let activityHTML = `
                <div class="recent-post">
                    <div class="media-body">
                        <h4 class="post-title">
                            <a class="text-inherit" href="${activityLink}" target="_blank">${activityName}</a>
                        </h4>
                    </div>
                </div>`;

      activitiesContainer.innerHTML += activityHTML;
    });
  } catch (error) {
    console.error("❌ Error fetching activities:", error);
    document.getElementById("activitiesContainer").innerHTML =
      "<p>⚠️ Failed to load activities.</p>";
  }
}
window.fetchActivities = fetchActivities;
