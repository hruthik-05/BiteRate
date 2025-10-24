<?php
// This file holds reusable, non-database utility functions.

/**
 * Function to generate star display HTML.
 * @param float $rating
 * @return string
 */
function generateStarDisplay($rating) {
    $fullStars = floor($rating);
    $hasHalfStar = ($rating - $fullStars) >= 0.5;
    $stars = '';
    for ($i = 0; $i < $fullStars; $i++) {
        $stars .= '<span class="star active">⭐</span>';
    }
    if ($hasHalfStar) {
        $stars .= '<span class="star active">⭐</span>';
    }
    $remainingStars = 5 - ceil($rating);
    for ($i = 0; $i < $remainingStars; $i++) {
        $stars .= '<span class="star">⭐</span>';
    }
    return $stars;
}
?>