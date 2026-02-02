<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RHT Monitoring</title>
</head>

<body>
  <div class="monitoring-container">
    <div>Temperature: <span id="Temperature">--</span>°C</div>
    <div>Humidity: <span id="Humidity">--</span>%</div>
    <div>timestamp: <span id="Timestamp">--</span></div>

    <button id="buttonA">Button A</button>
    <button id="buttonB">Button B</button>
    <button id="buttonC">Button C</button>
    <button id="buttonD">Button D</button>
  </div>
</body>

<!-- Prerequisites to make the ajax work -->
<script src="js/jquery.min.js"></script>

<script>
  // Element ID's
  var tempElement = document.getElementById("Temperature");
  var humElement = document.getElementById("Humidity");
  var timeElement = document.getElementById("Timestamp");

  // Button ID's Event Listeners
  var buttonA = document.getElementById("buttonA");
  var buttonB = document.getElementById("buttonB");
  var buttonC = document.getElementById("buttonC");
  var buttonD = document.getElementById("buttonD");

  buttonA.addEventListener("click", function() {
    console.log("Button A clicked!");
    fetchData(1, "Button A");
  });

  buttonB.addEventListener("click", function() {
    console.log("Button B clicked!");
    fetchData(2, "Button B");
  });

  buttonC.addEventListener("click", function() {
    console.log("Button C clicked!");
    fetchData(3, "Button C");
  });

  buttonD.addEventListener("click", function() {
    console.log("Button D clicked!");
    fetchData(4, "Button D");
  });

  function fetchData(FromFetchData, ButtonName) {
    console.log(FromFetchData, ButtonName);
    $.ajax({
      type: "GET",
      url: "api/select_data.php",
      data: {
        queryId: FromFetchData
      },
      dataType: "json",
      success: function(response) {
        console.log(response);
        tempElement.textContent = response[0].temperature;
        humElement.textContent = response[0].humidity;
        timeElement.textContent = response[0].timestamp;
      },
      error: function(xhr, status, error) {
        console.error("AJAX failed:", status, error);
      }
    });
  }
</script>

</html>