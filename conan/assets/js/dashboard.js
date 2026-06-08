
document.addEventListener("DOMContentLoaded", function () {
  document.getElementById("ping-status").innerText = "Server is Online.";
  document.getElementById("cpu-usage").innerText = "42%";
  document.getElementById("memory-usage").innerText = "68%";
  document.getElementById("disk-usage").innerText = "C: 80% used, D: 45% used";
  document.getElementById("uptime").innerText = "3 days 12 hours";

  fetch('assets/js/sites.json')
    .then(response => response.json())
    .then(data => {
      let container = document.getElementById("site-monitor");
      if (container) {
        container.innerHTML = data.websites.map((site, index) =>
          `<div class="card mb-3">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <strong>${site.name}</strong><br>
                  <a href="${site.url}" target="_blank">${site.url}</a>
                </div>
                <button class="btn btn-sm btn-outline-primary" onclick="toggleIframe(${index})">Preview</button>
              </div>
              <div id="iframe-${index}" style="display:none; margin-top: 1rem;">
                <iframe src="${site.url}" width="100%" height="300" style="border:1px solid #ccc;"></iframe>
              </div>
            </div>
          </div>`).join('');
      }
    });
});

function toggleIframe(index) {
  const iframe = document.getElementById(`iframe-${index}`);
  iframe.style.display = (iframe.style.display === 'none') ? 'block' : 'none';
}
