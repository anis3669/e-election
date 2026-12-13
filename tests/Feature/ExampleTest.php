<?php

it('shows the landing page', function () {
    $this->get('/')->assertOk();
});
