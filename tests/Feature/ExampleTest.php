<?php

test('beranda bisa dibuka tanpa login', function () {
    $this->seed();

    $this->get('/')->assertOk()->assertSee('TerraGenesis');
});
