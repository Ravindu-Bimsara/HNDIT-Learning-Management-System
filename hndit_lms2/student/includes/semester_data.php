<?php
/**
 * Shared semester configuration for Materials & Assignments pages
 */
function getSemesterConfig() {
    return [
        '1st' => [
            'num'   => '1st',
            'label' => '1st Semester',
            'mod'   => '01',
            'key'   => 'S01',
            'color' => '#3b82f6',
            'grad'  => 'linear-gradient(135deg,#3b82f6,#6366f1)',
            'glow'  => 'rgba(99,102,241,0.35)',
            'rgba'  => 'rgba(59,130,246,0.15)',
            'image' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80',
            'desc'  => 'Programming fundamentals & IT essentials',
            'icon'  => 'fa-code',
        ],
        '2nd' => [
            'num'   => '2nd',
            'label' => '2nd Semester',
            'mod'   => '02',
            'key'   => 'S02',
            'color' => '#10b981',
            'grad'  => 'linear-gradient(135deg,#10b981,#06b6d4)',
            'glow'  => 'rgba(16,185,129,0.35)',
            'rgba'  => 'rgba(16,185,129,0.15)',
            'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80',
            'desc'  => 'OOP, databases & web design',
            'icon'  => 'fa-database',
        ],
        '3rd' => [
            'num'   => '3rd',
            'label' => '3rd Semester',
            'mod'   => '03',
            'key'   => 'S03',
            'color' => '#f59e0b',
            'grad'  => 'linear-gradient(135deg,#f59e0b,#ef4444)',
            'glow'  => 'rgba(245,158,11,0.35)',
            'rgba'  => 'rgba(245,158,11,0.15)',
            'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80',
            'desc'  => 'Networking, mobile & advanced dev',
            'icon'  => 'fa-network-wired',
        ],
        '4th' => [
            'num'   => '4th',
            'label' => '4th Semester',
            'mod'   => '04',
            'key'   => 'S04',
            'color' => '#8b5cf6',
            'grad'  => 'linear-gradient(135deg,#8b5cf6,#ec4899)',
            'glow'  => 'rgba(139,92,246,0.35)',
            'rgba'  => 'rgba(139,92,246,0.15)',
            'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=800&q=80',
            'desc'  => 'Project work & industry placement',
            'icon'  => 'fa-briefcase',
        ],
    ];
}
