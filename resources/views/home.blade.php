<x-layout>

    <!-- carousel -->
    <div
      id="carouselExampleCaptions"
      class="carousel slide carousel-height"
      data-bs-ride="carousel"
    >
      <div class="carousel-indicators">
        @for($i=0; $i < count($carousel); $i++)
        <button
          type="button"
          data-bs-target="#carouselExampleCaptions"
          data-bs-slide-to="{{$i}}"
          @if($i == 0)
          class="active"
          aria-current="true"
          @endif
          aria-label="Slide 1"
        ></button>
        @endfor 
      </div>
      <div class="carousel-inner">
        @foreach($carousel as $image)
        <div class="carousel-item {{$loop->first ? 'active' : ''}}">
          <img
            src="/assets/images/{{$image->pic}}"
            class="d-block w-100"
            alt="..."
          />
          <div class="carousel-caption d-none d-md-block">
            <h5>{{$image->title}}</h5>
            <p>{{$image->description}}.</p>
          </div>
        </div>
        @endforeach 
        
      </div>
      <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide="prev"
      >
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide="next"
      >
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <!-- products grid -->
    <main class="container mt-4">
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="card">
            <div class="card-img-top">
              <img src="assets/images/airpods.jpeg" alt="AirPods Pro" />
            </div>
            <div class="card-body">
              <h5 class="card-title">AirPods Pro</h5>
              <p class="card-text">
                Noise-canceling earbuds with immersive sound.
              </p>
              <p class="card-text font-weight-bold">$249</p>
              <div class="d-flex justify-content-between">
                <a class="btn btn-primary" href="product.html">View</a>
                <button
                  onclick="addToCart('AirPods Pro', 249)"
                  class="btn btn-primary"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

</x-layout>