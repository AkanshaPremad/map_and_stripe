<x-app-layout>
    <div class="container" style="margin-top: 50px; text-align: center;">
        <h2 class="text-2xl font-bold mb-4">Order Product</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-md-4">
                <div class="card mx-auto" style="width: 18rem;">
                    <img src="https://stripe.com/img/v3/home/twitter.png" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Silver Package</h5>
                        <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Nobis nam deserunt vero fuga, voluptatum repellendus laboriosam minus natus dolores exercitationem repudiandae accusamus vitae sint reiciendis voluptatibus.</p>
                        <br>
                        <a href="{{route('stripe.chechout',['price' =>10,'product'=>'silver'])}}">Order Payment</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mx-auto" style="width: 18rem;">
                    <img src="https://stripe.com/img/v3/home/twitter.png" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Copper Package</h5>
                        <p class="card-text">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptas recusandae, in eaque quos eius, eveniet dolore necessitatibus ad quas similique nostrum unde?.</p>
                         <br>
                        <a href="{{route('stripe.chechout',['price' =>100,'product'=>'copper'])}}">Order Payment</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mx-auto" style="width: 18rem;">
                    <img src="https://stripe.com/img/v3/home/twitter.png" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">Gold Package</h5>
                        <p class="card-text">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Cumque optio, neque maiores, quod dolore perferendis nemo fugiat, repellat facere nihil laborum. Dolor amet labore tempore quaerat quod, ipsam magni nisi.</p>
                         <br>
                        <a href="{{route('stripe.chechout',['price' =>1000,'product'=>'gold'])}}">Order Payment</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
