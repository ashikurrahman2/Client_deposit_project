@extends('layouts.user')
@section('title', 'Dashboard')
@section('user_content')

<!-- Dashboard Cover Start -->
  <div class="container mt-4">
    <div class="row">
      
      <!-- Left Column -->
      <div class="col-lg-4">
        <!-- Tabs -->
<div class="mb-3 d-flex align-items-center">
  <button class="btn btn-success w-50 me-1">Activation</button>

  <div class="d-flex w-50 ms-1">
    <button class="btn btn-light flex-grow-1">Rent</button>
    <button class="btn btn-outline-secondary ms-2">
      <i class="bi bi-funnel-fill"></i>
    </button>
  </div>
</div>



        <!-- Services -->
        <div class="card p-3 mb-3">
          <h5 class="mb-2">Services</h5>
          <div class="d-flex flex-wrap">
            <button class="btn btn-outline-secondary service-btn">Any Other</button>
            <button class="btn btn-outline-secondary service-btn">Telegram</button>
            <button class="btn btn-outline-success service-btn">Whatsapp</button>
            <button class="btn btn-outline-secondary service-btn">Fastwin</button>
            <button class="btn btn-outline-secondary service-btn">Winzo Game</button>
            <button class="btn btn-outline-danger service-btn">Dream11</button>
            <button class="btn btn-outline-warning service-btn">Swiggy</button>
            <button class="btn btn-outline-danger service-btn">Zomato</button>
            <button class="btn btn-outline-primary service-btn">Flipkart</button>
            <button class="btn btn-outline-primary service-btn">Facebook</button>
            <button class="btn btn-outline-danger service-btn">Instagram</button>
            <button class="btn btn-outline-dark service-btn">Google,Youtube,Gmail</button>
          </div>
        </div>

        <!-- Country List -->
        <div class="card p-3">
          <h5>Countries</h5>
          <input class="form-control mb-3" placeholder="Search Country..">
          <div class="accordion" id="countryList">
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#country1">
                  🇮🇳 India <span class="ms-auto text-muted">From ₹3.00</span>
                </button>
              </h2>
              <div id="country1" class="accordion-collapse collapse" data-bs-parent="#countryList"></div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#country2">
                  🇨🇴 Colombia <span class="ms-auto text-muted">From ₹2.73</span>
                </button>
              </h2>
              <div id="country2" class="accordion-collapse collapse" data-bs-parent="#countryList"></div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#country3">
                  🇬🇧 England <span class="ms-auto text-muted">From ₹2.73</span>
                </button>
              </h2>
              <div id="country3" class="accordion-collapse collapse" data-bs-parent="#countryList"></div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#country4">
                  🇲🇾 Malaysia <span class="ms-auto text-muted">From ₹2.73</span>
                </button>
              </h2>
              <div id="country4" class="accordion-collapse collapse" data-bs-parent="#countryList"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column -->
      <div class="col-lg-8">
        <h4 class="mb-3">Popular Services</h4>
  <div class="row g-3">
    <!-- Service Card -->
    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="swiggy.png" alt="Swiggy" style="height:30px;">
          <div>
            <div class="fw-bold">Swiggy</div>
            <div class="text-muted small">India - Server 5</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹14.00 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="swiggy.png" alt="Swiggy" style="height:30px;">
          <div>
            <div class="fw-bold">Swiggy</div>
            <div class="text-muted small">India - Server 2</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹13.72 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="gmail.png" alt="Gmail" style="height:30px;">
          <div>
            <div class="fw-bold">Google,youtube,Gmail</div>
            <div class="text-muted small">India - Server 2</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹13.00 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="telegram.png" alt="Telegram" style="height:30px;">
          <div>
            <div class="fw-bold">Telegram</div>
            <div class="text-muted small">England - Server 5</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹37.00 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="rummy.png" alt="Rummy" style="height:30px;">
          <div>
            <div class="fw-bold">Rummy Master</div>
            <div class="text-muted small">India - Server 2</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹8.84 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="amazon.png" alt="Amazon" style="height:30px;">
          <div>
            <div class="fw-bold">Amazon</div>
            <div class="text-muted small">India - Server 5</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹13.00 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="telegram.png" alt="Telegram" style="height:30px;">
          <div>
            <div class="fw-bold">Telegram</div>
            <div class="text-muted small">Canada - Server 6</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹42.00 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="whatsapp.png" alt="Whatsapp" style="height:30px;">
          <div>
            <div class="fw-bold">Whatsapp</div>
            <div class="text-muted small">Canada - Server 5</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹72.00 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="zomato.png" alt="Zomato" style="height:30px;">
          <div>
            <div class="fw-bold">Zomato</div>
            <div class="text-muted small">India - Server 2</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹8.84 Buy</button>
      </div>
    </div>

    <div class="col-md-6">
      <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 shadow-sm">
        <div class="d-flex align-items-center gap-2">
          <img src="telegram.png" alt="Telegram" style="height:30px;">
          <div>
            <div class="fw-bold">Telegram</div>
            <div class="text-muted small">Canada - Server 5</div>
          </div>
        </div>
        <button class="btn btn-dark btn-sm rounded-pill">₹65.00 Buy</button>
      </div>
    </div>
  </div>

        <!-- How it Works -->
        <div class="card p-4 mt-4">
          <h5>How it works</h5>
          <p>Receive SMS messages to a virtual number from any available services</p>
          <div class="row text-center">
            <div class="col">
              <p><strong>Register</strong><br>an account on website</p>
            </div>
            <div class="col">
              <p><strong>Top up</strong><br>balance</p>
            </div>
            <div class="col">
              <p><strong>Receive SMS</strong><br>from any service you need</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<!-- Dashboard Cover End -->

@endsection