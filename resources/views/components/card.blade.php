<div class="container my-5">
  <div class="row">
    @foreach ($cards as $card)
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
         <img src="{{ asset($card['image']) }}" 
     class="card-img-top fixed-img" 
     alt="{{ $card['title'] }}">

          <div class="card-body">
            <h5 class="card-title">{{ $card['title'] }}</h5>
            <p class="card-text">{{ $card['description'] }}</p>

            <div class="inner-card">
              @include('components.component.componentcards')
            </div>

            <a href="#" class="btn btn-primary">Learn More</a>
          </div>

        </div>
      
      </div>
    @endforeach
  </div>
</div>
<style>
.fixed-img {
    height: 200px;          /* Set a fixed height */
    object-fit: cover;      /* Crop/scale image but keep it proportional */
    width: 100%;  
    border-radius: 20px;    /* Ensure it fills the width of the card */     
}
</style>
