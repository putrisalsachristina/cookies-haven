@foreach($testimonials as $testimonial)
    @include('testimonials.card', ['testimonial' => $testimonial])
@endforeach
