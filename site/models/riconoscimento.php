<?php

use Kirby\Cms\Page;

class RiconoscimentoPage extends Page
{
  /**
   * Resolves the winning player's nickname automatically from
   * Collezioni → Classifica Generale Giocatori based on the chosen metric
   * (or returns the manually selected player from Classifica Generale).
   */
  public function winnerNickname(): string
  {
    $metric = $this->metric()->or('kill')->value();

    if ($metric === 'manual' && $this->player()->isNotEmpty()) {
      return strtoupper($this->player()->value());
    }

    $generale = $this->site()->find('giocatori');
    if ($generale && method_exists($generale, 'aggregatePlayers')) {
      $rows = $generale->aggregatePlayers($metric);
      if (!empty($rows[0]['player'])) {
        return strtoupper($rows[0]['player']);
      }
    }

    return 'PLAYER';
  }

  public function awardLabel(): string
  {
    return $this->caption()->isNotEmpty()
      ? $this->caption()->value()
      : $this->title()->value();
  }
}
