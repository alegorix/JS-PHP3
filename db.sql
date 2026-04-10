CREATE TABLE produits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100),
    prix DECIMAL(10,2)
);

INSERT INTO produits (nom, prix) VALUES 
('iPhone 15', 899.00), ('Samsung S23', 750.00), 
('MacBook Air', 1100.00), ('iPad Pro', 950.00),
('Souris Gamer', 45.00), ('Clavier Mécanique', 85.00);