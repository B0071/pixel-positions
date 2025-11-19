<?php

it('belongs to employer', function () {
    $employer = App\Models\Employer::factory()->create();
    $job = App\Models\Job::factory()->create([
        'employer_id' => $employer->id
    ]);

    // Act
    $result = $job->employer->is($employer);

    // Assert
    expect($result)->toBeTrue();

});

it('can have tags', function(){
    $job = App\Models\Job::factory()->create();

    $job->tag('Frontend');

    expect($job->tags)->toHaveCount(1);
});
