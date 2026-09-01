<?php
require_once __DIR__ . '/../libs/fpdf/fpdf.php';

class PdfGenerator extends FPDF {
    private $documentTitle;

    public function setDocumentTitle($title) {
        $this->documentTitle = $title;
    }

    // En-tête commun
    function Header() {
        // Logo ou Nom de la plateforme
        $this->SetFont('Arial', 'B', 20);
        $this->SetTextColor(37, 99, 235); // var(--primary)
        $this->Cell(0, 10, 'EQUIP RENT', 0, 1, 'L');
        
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(100, 116, 139); // var(--text-muted)
        $this->Cell(0, 5, utf8_decode('Location d\'équipements professionnels'), 0, 1, 'L');
        $this->Cell(0, 5, 'Contact: contact@equiprent.com | +216 71 123 456', 0, 1, 'L');
        $this->Ln(10);

        // Ligne de séparation
        $this->SetDrawColor(226, 232, 240); // var(--border)
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(10);

        // Titre du document
        if (!empty($this->documentTitle)) {
            $this->SetFont('Arial', 'B', 16);
            $this->SetTextColor(15, 23, 42); // var(--text)
            $this->Cell(0, 10, utf8_decode($this->documentTitle), 0, 1, 'C');
            $this->Ln(10);
        }
    }

    // Pied de page commun
    function Footer() {
        $this->SetY(-20);
        $this->SetDrawColor(226, 232, 240);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
        $this->Ln(5);

        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(0, 5, utf8_decode('Généré le ' . date('d/m/Y à H:i:s') . ' par EQUIP RENT'), 0, 0, 'L');
        $this->Cell(0, 5, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }

    // Méthode utilitaire pour dessiner un bloc d'information
    public function renderInfoBlock($title, $lines) {
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(15, 23, 42);
        $this->SetFillColor(241, 245, 249);
        $this->Cell(0, 8, utf8_decode(" $title"), 0, 1, 'L', true);
        $this->Ln(4);
        
        $this->SetFont('Arial', '', 10);
        $this->SetTextColor(71, 85, 105);
        foreach ($lines as $line) {
            $this->Cell(40, 6, utf8_decode($line[0]) . ':', 0, 0);
            $this->SetFont('Arial', 'B', 10);
            $this->SetTextColor(15, 23, 42);
            $this->Cell(0, 6, utf8_decode($line[1]), 0, 1);
            $this->SetFont('Arial', '', 10);
            $this->SetTextColor(71, 85, 105);
        }
        $this->Ln(6);
    }
}

class DocumentGenerator {
    
    public static function generateContract($rental) {
        $pdf = new PdfGenerator();
        $pdf->AliasNbPages();
        $pdf->setDocumentTitle('CONTRAT DE LOCATION N° CTR-' . date('Y') . '-' . str_pad($rental['id_location'], 4, '0', STR_PAD_LEFT));
        $pdf->AddPage();

        // Bloc Client
        $pdf->renderInfoBlock('INFORMATIONS CLIENT', [
            ['Nom Complet', $rental['client_nom'] . ' ' . $rental['client_prenom']],
            ['Email', $rental['client_email']]
        ]);

        // Bloc Location
        $duree = (new DateTime($rental['date_debut']))->diff(new DateTime($rental['date_fin']))->days + 1;
        $pdf->renderInfoBlock('DÉTAILS DE LA LOCATION', [
            ['Équipement', $rental['equipement_nom']],
            ['Catégorie', $rental['nom_categorie']],
            ['Période', 'Du ' . date('d/m/Y', strtotime($rental['date_debut'])) . ' au ' . date('d/m/Y', strtotime($rental['date_fin']))],
            ['Durée', $duree . ' jour(s)'],
            ['Tarif Journalier', number_format($rental['prix_journalier'], 2) . ' DT'],
            ['Montant Total', number_format($rental['montant_total'], 2) . ' DT']
        ]);

        // Conditions
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetFillColor(241, 245, 249);
        $pdf->Cell(0, 8, utf8_decode(" CONDITIONS GÉNÉRALES"), 0, 1, 'L', true);
        $pdf->Ln(4);

        $pdf->SetFont('Arial', '', 10);
        $pdf->SetTextColor(71, 85, 105);
        $conditions = [
            "1. Le locataire s'engage à restituer l'équipement dans le même état qu'à la réception.",
            "2. En cas de retard, des pénalités journalières équivalentes au double du tarif seront appliquées.",
            "3. Tout dommage matériel sera facturé au locataire.",
            "4. L'équipement reste la propriété exclusive de EQUIP RENT durant toute la période."
        ];
        foreach ($conditions as $c) {
            $pdf->MultiCell(0, 6, utf8_decode($c));
        }

        // Signatures
        $pdf->Ln(15);
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(95, 6, utf8_decode('Signature EQUIP RENT'), 0, 0, 'C');
        $pdf->Cell(95, 6, utf8_decode('Signature Client (précédée de "Lu et approuvé")'), 0, 1, 'C');

        $pdf->Output('I', 'Contrat_Location_' . $rental['id_location'] . '.pdf');
    }

    public static function generateInvoice($rental) {
        $pdf = new PdfGenerator();
        $pdf->AliasNbPages();
        $pdf->setDocumentTitle('FACTURE N° FAC-' . date('Y') . '-' . str_pad($rental['id_location'], 4, '0', STR_PAD_LEFT));
        $pdf->AddPage();

        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 6, 'Date de facturation : ' . date('d/m/Y'), 0, 1, 'R');
        $pdf->Ln(10);

        // Facturé à
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 8, utf8_decode('Facturé à :'), 0, 1);
        $pdf->SetFont('Arial', '', 11);
        $pdf->Cell(0, 6, utf8_decode($rental['client_nom'] . ' ' . $rental['client_prenom']), 0, 1);
        $pdf->Cell(0, 6, utf8_decode($rental['client_email']), 0, 1);
        $pdf->Ln(10);

        // Tableau des prestations
        $pdf->SetFillColor(37, 99, 235);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Arial', 'B', 10);
        
        $pdf->Cell(80, 10, utf8_decode(' Description'), 1, 0, 'L', true);
        $pdf->Cell(30, 10, utf8_decode(' Durée (j)'), 1, 0, 'C', true);
        $pdf->Cell(40, 10, utf8_decode(' Tarif U. (DT)'), 1, 0, 'R', true);
        $pdf->Cell(40, 10, utf8_decode(' Total (DT)'), 1, 1, 'R', true);

        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetFont('Arial', '', 10);
        $duree = (new DateTime($rental['date_debut']))->diff(new DateTime($rental['date_fin']))->days + 1;
        $subtotal = $duree * $rental['prix_journalier'];

        $pdf->Cell(80, 10, utf8_decode(' Location: ' . $rental['equipement_nom']), 1, 0, 'L');
        $pdf->Cell(30, 10, $duree, 1, 0, 'C');
        $pdf->Cell(40, 10, number_format($rental['prix_journalier'], 2), 1, 0, 'R');
        $pdf->Cell(40, 10, number_format($subtotal, 2), 1, 1, 'R');

        if ($rental['frais_additionnels'] > 0) {
            $pdf->Cell(80, 10, utf8_decode(' Frais additionnels (Retard/Dommages)'), 1, 0, 'L');
            $pdf->Cell(30, 10, '-', 1, 0, 'C');
            $pdf->Cell(40, 10, '-', 1, 0, 'R');
            $pdf->Cell(40, 10, number_format($rental['frais_additionnels'], 2), 1, 1, 'R');
        }

        // Totaux
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 10);
        $totalFinal = $rental['montant_total'] + $rental['frais_additionnels'];
        
        $pdf->Cell(150, 8, 'Sous-total :', 0, 0, 'R');
        $pdf->Cell(40, 8, number_format($rental['montant_total'], 2) . ' DT', 0, 1, 'R');
        
        if ($rental['frais_additionnels'] > 0) {
            $pdf->Cell(150, 8, 'Frais Add. :', 0, 0, 'R');
            $pdf->Cell(40, 8, number_format($rental['frais_additionnels'], 2) . ' DT', 0, 1, 'R');
        }
        
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetFillColor(241, 245, 249);
        $pdf->Cell(150, 10, 'TOTAL NET A PAYER :', 0, 0, 'R', true);
        $pdf->Cell(40, 10, number_format($totalFinal, 2) . ' DT', 0, 1, 'R', true);

        $pdf->Ln(20);
        $pdf->SetFont('Arial', 'I', 9);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->Cell(0, 5, utf8_decode('Merci de votre confiance. Facture payable à réception.'), 0, 1, 'C');

        $pdf->Output('I', 'Facture_' . $rental['id_location'] . '.pdf');
    }

    public static function generateReceipt($rental) {
        $pdf = new PdfGenerator();
        $pdf->AliasNbPages();
        $pdf->setDocumentTitle('REÇU DE PAIEMENT N° REC-' . date('Y') . '-' . str_pad($rental['id_location'], 4, '0', STR_PAD_LEFT));
        $pdf->AddPage();

        $totalFinal = $rental['montant_total'] + $rental['frais_additionnels'];

        $pdf->SetFont('Arial', '', 12);
        $pdf->MultiCell(0, 8, utf8_decode(
            "Nous confirmons avoir reçu de la part de :\n\n" . 
            $rental['client_nom'] . " " . $rental['client_prenom'] . "\n(" . $rental['client_email'] . ")\n\n" .
            "La somme totale de : " . number_format($totalFinal, 2) . " DT\n\n" .
            "Pour le règlement de la location N° " . $rental['id_location'] . " concernant l'équipement :\n" . 
            $rental['equipement_nom'] . "\n\n" .
            "Période de location : du " . date('d/m/Y', strtotime($rental['date_debut'])) . " au " . date('d/m/Y', strtotime($rental['date_fin'])) . "."
        ));

        $pdf->Ln(20);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 10, 'Signature Cachet de l\'entreprise', 0, 1, 'R');

        $pdf->Output('I', 'Recu_' . $rental['id_location'] . '.pdf');
    }
}
