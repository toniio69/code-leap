<?php

// Diagnose current root elements of the mounted profile page component

use App\Livewire\Pages\Settings\Appearance;
use App\Livewire\Pages\Settings\Profile;
use App\Livewire\Pages\Settings\Security;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

auth()->setUser(User::first());

function bodyRoots(string $html): array
{
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="utf-8">'.$html);
    $body = $dom->getElementsByTagName('body')->item(0);
    $tags = [];
    if ($body) {
        foreach ($body->childNodes as $child) {
            if ($child->nodeType == XML_ELEMENT_NODE && $child->tagName !== 'script') {
                $tags[] = '<'.$child->tagName.'>';
            }
        }
    }

    return $tags;
}

foreach ([
    'profile' => Profile::class,
    'appearance' => Appearance::class,
    'security' => Security::class,
] as $name => $class) {
    try {
        $html = Livewire\Livewire::mount($class);
        echo $name, ': OK roots=', json_encode(bodyRoots(is_string($html) ? $html : $html->html())), PHP_EOL;
    } catch (Throwable $e) {
        echo $name, ': FAIL ', get_class($e), ' - ', substr($e->getMessage(), 0, 160), PHP_EOL;
    }
}
