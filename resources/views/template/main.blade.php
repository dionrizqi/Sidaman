<?php if (session()->get('level') == 'emp') { ?>
    @include('template.header')

    @include('template.navbar')

    @include('template.content')

    @include('template.footer')

<?php } else { ?>
    @include('template.header')

    @include('template.sidebar')

    @include('template.navbar')

    @include('template.content')

    @include('template.footer')
<?php } ?>