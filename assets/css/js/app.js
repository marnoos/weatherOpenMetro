document.addEventListener("DOMContentLoaded", () => {
  cekCuaca();
});

function cekCuaca() {
  let kota = document.getElementById("kota").value;

  if (kota.trim() === "") {
    kota = "Jakarta";
  }

  document.getElementById("hasil").innerHTML = `
        <div class="alert alert-info">
            Memuat data cuaca...
        </div>
    `;

  fetch("api/cuaca.php?kota=" + encodeURIComponent(kota))
    .then((response) => response.json())
    .then((data) => {
      if (data.error) {
        throw new Error(data.error);
      }

      document.getElementById("hasil").innerHTML = `
                <div class="card shadow">

                    <div class="card-header">
                        <h3 class="mb-0">📍 ${kota}</h3>
                    </div>

                    <div class="card-body">

                        <h1 class="text-primary">
                            ${data.current.temperature_2m}°C
                        </h1>

                        <hr>

                        <p>
                            💧 Kelembaban :
                            <strong>
                                ${data.current.relative_humidity_2m}%
                            </strong>
                        </p>

                        <p>
                            🌧 Curah Hujan :
                            <strong>
                                ${data.current.rain} mm
                            </strong>
                        </p>

                        <p>
                            🕒 Waktu :
                            <strong>
                                ${data.current.time}
                            </strong>
                        </p>

                    </div>

                </div>
            `;
    })
    .catch((error) => {
      console.error(error);

      document.getElementById("hasil").innerHTML = `
                <div class="alert alert-danger">
                    ${error.message}
                </div>
            `;
    });
}

document.addEventListener("keypress", function (event) {
  if (event.key === "Enter") {
    cekCuaca();
  }
});
