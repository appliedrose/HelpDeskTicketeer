<?php

namespace App\Support;

class Badge
{
    /**
     * Map a short color key (stored in the DB) to its full Tailwind classes.
     * Keeping the classes written out literally here (not built dynamically)
     * ensures Tailwind's build step actually generates the CSS for them.
     */
    public static function classes(?string $key): string
    {
        return match ($key) {
            'green'  => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            'blue'   => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
            'teal'   => 'bg-teal-100 text-teal-800 dark:bg-teal-900 dark:text-teal-200',
            'red'    => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
            'orange' => 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200',
            'gray'   => 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200',
            'indigo' => 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
            'purple' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
            'cyan'   => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-200',
            'yellow' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
            'pink'   => 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-200',
            'slate'  => 'bg-slate-100 text-slate-800 dark:bg-slate-700 dark:text-slate-200',
            default  => 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200',
        };
    }
    public static function hex(?string $key): string
    {
        return match ($key) {
            'green'  => '#22c55e',
            'blue'   => '#3b82f6',
            'teal'   => '#14b8a6',
            'red'    => '#ef4444',
            'orange' => '#f97316',
            'gray'   => '#9ca3af',
            'indigo' => '#6366f1',
            'purple' => '#a855f7',
            'cyan'   => '#06b6d4',
            'yellow' => '#eab308',
            'pink'   => '#ec4899',
            'slate'  => '#64748b',
            default  => '#9ca3af',
        };
    }
}