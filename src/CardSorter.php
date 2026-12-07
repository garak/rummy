<?php

namespace Garak\Rummy;

use Garak\Card\Card;
use Garak\Card\CardComparator;
use Garak\Card\RankOrder;

/**
 * Sorts by suit, then by rummy value (ace first). Jokers go last.
 */
final class CardSorter
{
    /** @param array<int|string, Card> $cards */
    public static function sort(array &$cards): void
    {
        \usort($cards, new CardComparator(RankOrder::aceLow()));
    }
}
