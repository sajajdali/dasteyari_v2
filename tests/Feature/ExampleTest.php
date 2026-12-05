<?php

test('application home responds successfully', function () {
    $this->seed();
    $this->get('/')->assertOk();
});
