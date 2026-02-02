<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/icon.css">
  <link rel="stylesheet" href="toastr/toastr.css">
</head>

<script src="mqtt/mqttws31.js"></script>
<?php include("mqtt/mqtt.php"); ?>

<body onload="client.connect(options);">
  <div class="content">

    <div class="left-content">
      <div class="upper-left-content">

        <div class="upper-title">

          <div class="logo"> <i class="fluent--iot-20-regular"></i> </div>
          <div class="title">
            <div class="main"> MAIN TITLE </div>
            <div class="sub"> Sub title </div>
          </div>

        </div>

        <div class="upper-nav">
          <div class="dashboard active">Dashboard</div>
          <div class="atheletes"> Atheletes</div>
          <div class="records"> Records</div>
        </div>

      </div>

      <div class="lower-left-content">
        <div class="reference-upper">
          <div class="reference-title"> Reference </div>
          <div class="reference-sub"> Sub title </div>
        </div>

        <div class="reference-lower">
          <div class="setting">Setting</div>
          <div class="logout">Logout</div>
        </div>
      </div>
    </div>

    <div class="right-content">
      <div class="right-dashboard">
        <div class="main-dashboard">Main Dashboard</div>
        <div class="sub-dashboard"> Sub Dashboard</div>
      </div>

      <div class="right-athletes">
        <div class="card">
          <div class="card-head">
            <div class="card-head-title"> Registered Athlethes</div>
            <div class="card-head-banner background-blue"> Total </div>
          </div>

          <div class="card-count" id="reg_athletes_val">128</div>
          <div class="card-sub-title"> All atheletes in the system</div>
        </div>

        <div class="card">
          <div class="card-head">
            <div class="card-head-title">ECG Scans Today</div>
            <div class="card-head-banner background-red"> Today</div>
          </div>
          <div class="card-count" id="ecg_scans_val">24</div>
          <div class="card-sub-title"> Based on today's date</div>
        </div>

        <div class="card">
          <div class="card-head">
            <div class="card-head-title">Abnormal Readings</div>
            <div class="card-head-banner background-green">Alert</div>
          </div>
          <div class="card-count" id="abnormal_readings_val">3</div>
          <div class="card-sub-title">Flagged Review</div>
        </div>
      </div>

      <div class="recent-readings">
        <div class="table">
          <div class="table-header">
            <div class="table-header-titles">
              <div class="table-header-title">Recent Abnormal Readings</div>
              <div class="table-header-sub">Latest records flagged as abnormal</div>
            </div>
            <div class="table-header-button">
              <button>View Records</button>
            </div>
          </div>
          <div class="table-body">
            <table>
              <tr>
                <th>Record ID</th>
                <th>Athlete</th>
                <th>Time</th>
                <th>Status</th>
              </tr>
              <tr>
                <td>REC-10421</td>
                <td>D. Santos</td>
                <td>09:42 AM</td>
                <td>Abnormal</td>
              </tr>
              <tr>
                <td>REC-10418</td>
                <td>K. Reyes</td>
                <td>08:57 AM</td>
                <td>Abnormal</td>
              </tr>
            </table>
          </div>

          <button id="button-click-me-A">Click Me!</button>
          <button id="button-click-me-B">Click Me!</button>

          <p id="change-me">Hello!</p>

          <p id="SampleValue">--</p>

        </div>


        <div class="summary">
          <div class="summary-a1">
            <div class="summary-a11">
              <div class="summary-a11-head-title">Today's Summary</div>
              <div class="summary-a11-sub-title">Quick glance health screening stats</div>
            </div>
            <div class="summary-a12">Export</div>
          </div>
          <div class="summary-a2">
            <div class="summary-a21"> Normal </div>
            <div class="summary-a22"> 21 </div>
            <div class="summary-a23"> Most scans fall within normal rhytm</div>
          </div>

          <div class="summary-a3">
            <div class="summary-a31"> Needs Review </div>
            <div class="summary-a32"> 3 </div>
            <div class="summary-a33"> Flagged for abnormal pattern </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <script src="js/jquery.min.js"></script>
  <script src="toastr/toastr.min.js"></script>

  <script>
    var buttonA = document.getElementById('button-click-me-A');
    var buttonB = document.getElementById('button-click-me-B');

    // Better Way to do it
    buttonA.addEventListener('click', function() {
      var message = new Messaging.Message(" Button Clicked from Web ");
      message.destinationName = "TryWeb/RelayA";
      message.qos = 0;
      client.send(message);
    });

    // Better Way to do it
    buttonB.addEventListener('click', function() {
      var message = new Messaging.Message(" Button Clicked from Web ");
      message.destinationName = "TryWeb/RelayB";
      message.qos = 0;
      client.send(message);
    });

    // Sample button function using onclick on html
    // function changeMeButton() {
    //   toastr.success(`Clicked the button!`, 'Success');
    //   changeMe.innerText = "You clicked the button!";
    // }
  </script>

</body>

</html>