// db/schema.ts
import { pgTable, serial, text, integer } from "drizzle-orm/pg-core";

export const jeux = pgTable("jeux", {
  id: serial().primaryKey(),
  nom: text().notNull(),
  genre: text(),
  note: integer(),
  annee: integer(),
});
