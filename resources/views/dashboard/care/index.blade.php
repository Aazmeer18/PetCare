@extends('dashboard.owner')

@section('content')

<div style="width:80vw; padding:20px; margin-left:250px;">

    <h2 style="font-size:26px; font-weight:700; color:#2c3e50; margin-bottom:20px;">🐾 Care Options</h2>

    @foreach($categories as $category => $options)
        <h4 style="margin-top:30px; font-size:20px; font-weight:600; color:#34495e;">{{ $category }}</h4>

        <div style="margin-top:10px;">
            @foreach($options as $option)
                <div style="border:1px solid #ddd; border-radius:6px; margin-bottom:10px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.1);">

                    <!-- Accordion Header -->
                    <div onclick="toggleAccordion(this)"
                         style="background:#f7f9fa; padding:14px 18px; cursor:pointer; font-weight:600; color:#2c3e50; display:flex; justify-content:space-between; align-items:center;">
                        <span>{{ $option->title }} <small style="color:#7f8c8d;">({{ $option->type }})</small></span>
                        <span style="transition:transform 0.3s;">➕</span>
                    </div>

                    <!-- Accordion Body -->
                    <div style="max-height:0; overflow:hidden; transition:max-height 0.4s ease; background:#fff; padding:0 18px;">
                        <div style="padding:15px 0;">
                            @if($option->type == 'Video' && $option->video_link)
                                <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:8px;">
                                    <iframe src="{{ $option->video_link }}"
                                            title="{{ $option->title }}"
                                            style="position:absolute; top:0; left:0; width:100%; height:100%; border:none;"
                                            allowfullscreen>
                                    </iframe>
                                </div>
                            @endif

                            @if($option->type != 'Video' && $option->content)
                                <p style="font-size:15px; color:#555; line-height:1.6;">{{ $option->content }}</p>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @endforeach

</div>

<script>
function toggleAccordion(header) {
    let body = header.nextElementSibling;
    let icon = header.querySelector("span:last-child");

    if (body.style.maxHeight && body.style.maxHeight !== "0px") {
        body.style.maxHeight = "0";
        icon.textContent = "➕";
    } else {
        body.style.maxHeight = body.scrollHeight + "px";
        icon.textContent = "➖";
    }
}
</script>

@endsection
