// Simple movie video links
const movieLinks = {
    "3 Idiots": "https://www.youtube.com/embed/K0eDlFX9GMc",
    "Dangal": "https://www.youtube.com/embed/x_7YlGv9u1g",
    "Sholay": "https://www.youtube.com/embed/vx2J3q9xOoA",
    "PK": "https://www.youtube.com/embed/82ZEDGPCkT8",
    "Kabir Singh": "https://www.youtube.com/embed/RiANSSgCuJk"
  };
  
  // Play movie in popup
  function playMovie(title) {
    let url = movieLinks[title];
    if (!url) return alert("No video for " + title);
  
    // Create popup only once
    let modal = document.getElementById("videoModal");
    if (!modal) {
      modal = document.createElement("div");
      modal.id = "videoModal";
      modal.innerHTML = `
        <div style="position:fixed;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(0,0,0,.8);z-index:9999;">
          <div style="position:relative;width:80%;max-width:800px;">
            <iframe id="movieFrame" width="100%" height="450" frameborder="0" allowfullscreen></iframe>
            <button onclick="closeMovie()" style="position:absolute;top:-40px;right:0;background:#ff6b35;color:#fff;border:none;padding:8px 12px;border-radius:6px;cursor:pointer;">✖ Close</button>
          </div>
        </div>`;
      document.body.appendChild(modal);
    }
    document.getElementById("movieFrame").src = url;
    modal.style.display = "flex";
  }
  
  // Close popup
  function closeMovie() {
    let modal = document.getElementById("videoModal");
    if (modal) {
      modal.style.display = "none";
      document.getElementById("movieFrame").src = "";
    }
  }
  
  // Highlight nav menu
  document.querySelectorAll("nav a").forEach(a =>
    a.onclick = () => {
      document.querySelectorAll("nav a").forEach(x => x.style.background = "");
      a.style.background = "#ff6b35";
    }
  );
  
  // Debug log
  window.onload = () => console.log("Welcome to Sasta Netflix!");
  