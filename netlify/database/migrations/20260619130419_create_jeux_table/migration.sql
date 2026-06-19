CREATE TABLE "jeux" (
	"id" serial PRIMARY KEY,
	"nom" text NOT NULL,
	"genre" text,
	"note" integer,
	"annee" integer
);
