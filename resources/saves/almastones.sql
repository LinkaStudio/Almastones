CREATE TABLE Themes(
   id_theme INT NOT NULL AUTO_INCREMENT,
   titre_theme VARCHAR(50),
   PRIMARY KEY(id_theme)
);

CREATE TABLE Couleurs(
   id_couleur INT NOT NULL AUTO_INCREMENT,
   couleur VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_couleur)
);

CREATE TABLE Specs(
   id_spec INT NOT NULL AUTO_INCREMENT,
   taille INT NOT NULL,
   poids INT NOT NULL,
   dimension INT NOT NULL,
   PRIMARY KEY(id_spec)
);

CREATE TABLE Breloques(
   id_breloque INT NOT NULL AUTO_INCREMENT,
   nom INT NOT NULL,
   img VARCHAR(50),
   PRIMARY KEY(id_breloque)
);

CREATE TABLE GroupeThemes(
   id_groupeTheme INT NOT NULL,
   id_theme INT NOT NULL,
   PRIMARY KEY(id_groupeTheme),
   FOREIGN KEY(id_theme) REFERENCES Themes(id_theme)
);

CREATE TABLE GroupesCouleurs(
   id_groupeCouleur INT NOT NULL,
   id_couleur INT NOT NULL,
   PRIMARY KEY(id_groupeCouleur),
   FOREIGN KEY(id_couleur) REFERENCES Couleurs(id_couleur)
);

CREATE TABLE GroupeSpecs(
   id_groupeSpec INT NOT NULL,
   id_spec INT NOT NULL,
   PRIMARY KEY(id_groupeSpec),
   FOREIGN KEY(id_spec) REFERENCES Specs(id_spec)
);

CREATE TABLE Pierres(
   id_pierre INT NOT NULL AUTO_INCREMENT,
   nom VARCHAR(50) NOT NULL,
   description VARCHAR(50) NOT NULL,
   signeAstro VARCHAR(50),
   id_groupeCouleur INT NOT NULL,
   id_groupeTheme INT NOT NULL,
   PRIMARY KEY(id_pierre),
   FOREIGN KEY(id_groupeCouleur) REFERENCES GroupesCouleurs(id_groupeCouleur),
   FOREIGN KEY(id_groupeTheme) REFERENCES GroupeThemes(id_groupeTheme)
);

CREATE TABLE GroupePierres(
   id_groupePierre INT NOT NULL,
   id_pierre INT NOT NULL,
   PRIMARY KEY(id_groupePierre),
   FOREIGN KEY(id_pierre) REFERENCES Pierres(id_pierre)
);

CREATE TABLE PierresRoulees(
   id_pr INT NOT NULL AUTO_INCREMENT,
   id_groupeSpec INT NOT NULL,
   id_groupePierre INT NOT NULL,
   PRIMARY KEY(id_pr),
   FOREIGN KEY(id_groupeSpec) REFERENCES GroupeSpecs(id_groupeSpec),
   FOREIGN KEY(id_groupePierre) REFERENCES GroupePierres(id_groupePierre)
);

CREATE TABLE PierresBrutes(
   id_pb INT NOT NULL AUTO_INCREMENT,
   id_groupeSpec INT NOT NULL,
   id_groupePierre INT NOT NULL,
   PRIMARY KEY(id_pb),
   FOREIGN KEY(id_groupeSpec) REFERENCES GroupeSpecs(id_groupeSpec),
   FOREIGN KEY(id_groupePierre) REFERENCES GroupePierres(id_groupePierre)
);

CREATE TABLE Pointes(
   id_pointe INT NOT NULL AUTO_INCREMENT,
   id_groupeSpec INT NOT NULL,
   id_groupePierre INT NOT NULL,
   PRIMARY KEY(id_pointe),
   FOREIGN KEY(id_groupeSpec) REFERENCES GroupeSpecs(id_groupeSpec),
   FOREIGN KEY(id_groupePierre) REFERENCES GroupePierres(id_groupePierre)
);

CREATE TABLE GroupeBreloques(
   id_groupeBreloque INT NOT NULL,
   id_breloque INT NOT NULL,
   PRIMARY KEY(id_groupeBreloque),
   FOREIGN KEY(id_breloque) REFERENCES Breloques(id_breloque)  
);

CREATE TABLE Bracelet(
   id_bracelet INT NOT NULL AUTO_INCREMENT,
   id_groupeBreloque INT NOT NULL,
   id_groupeSpec INT NOT NULL,
   id_groupePierre INT NOT NULL,
   PRIMARY KEY(id_bracelet),
   FOREIGN KEY(id_groupeBreloque) REFERENCES GroupeBreloques(id_groupeBreloque),
   FOREIGN KEY(id_groupeSpec) REFERENCES GroupeSpecs(id_groupeSpec),
   FOREIGN KEY(id_groupePierre) REFERENCES GroupePierres(id_groupePierre)
);

CREATE TABLE TypeEncens(
   id_type INT NOT NULL AUTO_INCREMENT,
   nom VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_type)
);

CREATE TABLE PorteEncens(
   id_porteEncens INT NOT NULL AUTO_INCREMENT,
   nom VARCHAR(50) NOT NULL,
   id_groupeSpec INT NOT NULL,
   PRIMARY KEY(id_porteEncens),
   FOREIGN KEY(id_groupeSpec) REFERENCES GroupeSpecs(id_groupeSpec)
);

CREATE TABLE Matiere(
   id_matiere INT NOT NULL AUTO_INCREMENT,
   nom VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_matiere)
);

CREATE TABLE PorteClefs(
   id_porteClef INT NOT NULL AUTO_INCREMENT,
   id_groupeBreloque INT NOT NULL,
   id_groupePierre INT NOT NULL,
   PRIMARY KEY(id_porteClef),
   FOREIGN KEY(id_groupeBreloque) REFERENCES GroupeBreloques(id_groupeBreloque),
   FOREIGN KEY(id_groupePierre) REFERENCES GroupePierres(id_groupePierre)
);

CREATE TABLE Pendules(
   id_porteClef INT NOT NULL AUTO_INCREMENT,
   id_matiere INT NOT NULL,
   id_groupePierre INT NOT NULL,
   PRIMARY KEY(id_porteClef),
   FOREIGN KEY(id_matiere) REFERENCES Matiere(id_matiere),
   FOREIGN KEY(id_groupePierre) REFERENCES GroupePierres(id_groupePierre)
);

CREATE TABLE Galets(
   id_galet INT NOT NULL AUTO_INCREMENT,
   id_groupePierre INT NOT NULL,
   id_groupeSpec INT NOT NULL,
   PRIMARY KEY(id_galet),
   FOREIGN KEY(id_groupePierre) REFERENCES GroupePierres(id_groupePierre),
   FOREIGN KEY(id_groupeSpec) REFERENCES GroupeSpecs(id_groupeSpec)
);

CREATE TABLE Encens(
   id_encens INT NOT NULL AUTO_INCREMENT,
   nom VARCHAR(50) NOT NULL,
   vertus VARCHAR(50),
   id_groupeSpec INT NOT NULL,
   id_type INT NOT NULL,
   PRIMARY KEY(id_encens),
   FOREIGN KEY(id_groupeSpec) REFERENCES GroupeSpecs(id_groupeSpec),
   FOREIGN KEY(id_type) REFERENCES TypeEncens(id_type)
);