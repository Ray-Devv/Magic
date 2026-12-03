<?php

namespace Controllers;

use Twig\Environment;

class CardController {
    private Environment $templates;

    public function __construct(Environment $twig) {
        $this->templates = $twig;
    }

    public function displayAddCard(?string $message = null): void {
        echo $this->templates->render('add-card.twig', [
            'message' => $message
        ]);
    }

    public function displayEditCard(string $id): void {
        // TODO pré-remplir
        echo $this->templates->render('add-card.twig', [
            'id' => $id
        ]);
    }

    public function displayAddExtension(): void {
        echo $this->templates->render('add-extension.twig');
    }
}
