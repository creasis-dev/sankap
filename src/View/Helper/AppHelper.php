<?php
namespace App\View\Helper;

use Cake\View\Helper;
use Cake\I18n\DateTime;

class AppHelper extends Helper
{
    public function getGreeting(): string
    {
        $hour = (int)DateTime::now()->format('H');

        if ($hour >= 12 && $hour < 18) {
            return __('Bon après-midi');
        }
        if ($hour >= 18 && $hour < 23) {
            return __('Bonsoir');
        }
        return __('Bonjour');
    }
} 