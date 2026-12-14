1. Règles de gestion
RG1 : La coopérative possède plusieurs motos et emploie plusieurs livreurs.
RG2 : Un livreur peut changer de moto d'un jour à l'autre.
RG3 : Un livreur ne change jamais de moto en cours de tournée : une tournée a exactement une moto et un livreur.
RG4 : Une tournée est un départ d'un dépôt vers une zone de livraison (l'aller), suivi du retour au dépôt.
RG5 : La distance en km est connue à l'avance pour chaque couple (dépôt, zone).
RG6 : Pour chaque tournée, on saisit la date et l'heure de début, la date et l'heure de fin, la recette (frais de livraison encaissés) et le carburant.
RG7 : Bénéfice d'une tournée = recette − carburant.
RG8 : Une moto peut avoir plusieurs périodes de panne, chacune avec une date de début et une date de fin. Pendant une panne, la moto n'est pas disponible.
RG9 : Une moto doit travailler 25 jours par mois (base du taux de pannes).
RG10 : Chaque moto a un versement minimum.
RG11 : Le versement d'un livreur pour une journée = total des recettes de la moto ce jour-là.
RG12 : Le livreur gagne 25 % du versement si celui-ci est supérieur ou égal au versement minimum, et 8 % s'il est inférieur.
RG13 : Les pourcentages (25 % et 8 %) et les versements minimums sont modifiables. Chaque valeur est conservée avec sa date d'effet, donc le salaire d'un jour passé se calcule avec les valeurs en vigueur ce jour-là;

2.MCD
 ┌─────────────────┐                              ┌──────────────┐
 │      MOTO       │                              │   LIVREUR    │
 │─────────────────│                              │──────────────│
 │ id_moto         │                              │ id_livreur   │
 │ immatriculation │                              │ nom          │
 └──┬─────┬─────┬──┘                              └──────┬───────┘
    │0,n  │0,n  │0,n                                     │0,n
(EFFECTUER)│  (AVOIR_VM)                              (CONDUIRE)
    │1,1  │ (SUBIR_PANNE)                                │1,1
    │     │     │                                        │
    │     │     └──────────────┐   ┌─────────────────────┘
    │     │                    │   │
    │     │             ┌──────┴───┴─────────┐
    │     │             │      TOURNEE       │
    │     │             │────────────────────│
    │     │             │ id_tournee         │
    │     │             │ debut              │
    │     │             │ fin                │
    │     │             │ recette            │
    │     │             │ carburant          │
    │     │             └────┬──────────┬────┘
    │     │                  │1,1       │1,1
    │     │              (PARTIR_DE) (ALLER_VERS)
    │     │                  │0,n       │0,n
    │     │             ┌────┴───┐  ┌───┴─────┐
    │     │             │ DEPOT  │  │  ZONE   │
    │     │             │────────│  │─────────│
    │     │             │id_depot│  │id_zone  │
    │     │             │nom     │  │nom      │
    │     │             └───┬────┘  └────┬────┘
    │     │                 │0,n         │0,n
    │     │                 └─(DISTANCE)─┘
    │     │                    km  (association porteuse)
    │     │
    │     ├─(SUBIR_PANNE)─1,1── PANNE (id_panne, date_debut, date_fin)
    │     └─(AVOIR_VM)────1,1── VERSEMENT_MINIMUM (id_vm, montant, date_effet)
    │
    └─ (EFFECUTER) vers TOURNEE (cf. haut)

 ┌─────────────────────────────┐
 │       TAUX_SALAIRE          │   (entité autonome, sans lien)
 │─────────────────────────────│
 │ id_taux                     │
 │ taux_haut  (25 %)           │
 │ taux_bas   (8 %)            │
 │ date_effet                  │
 └─────────────────────────────┘

3.ajout du MLD:
MOTO(id_moto, immatriculation)
LIVREUR(id_livreur, nom)
DEPOT(id_depot, nom)
ZONE(id_zone, nom)
DISTANCE(#id_depot, #id_zone, km)                    clé primaire = (id_depot, id_zone)
TOURNEE(id_tournee, debut, fin, recette, carburant,
        #id_moto, #id_livreur, #id_depot, #id_zone)  (id_depot, id_zone) référence DISTANCE
PANNE(id_panne, date_debut, date_fin, #id_moto)
VERSEMENT_MINIMUM(id_vm, montant, date_effet, #id_moto)
TAUX_SALAIRE(id_taux, taux_haut, taux_bas, date_effet)