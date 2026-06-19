import type { Config } from "@netlify/functions";
import { db } from "../../db/index.js";
import { jeux } from "../../db/schema.js";
import { eq } from "drizzle-orm";

export default async (req: Request, context: any) => {
  const url = new URL(req.url);
  const idParam = context.params?.id;

  if (req.method === "GET" && idParam) {
    const id = parseInt(idParam, 10);
    const [jeu] = await db.select().from(jeux).where(eq(jeux.id, id));
    if (!jeu) return new Response("Not found", { status: 404 });
    return Response.json(jeu);
  }

  if (req.method === "GET") {
    const tous = await db.select().from(jeux);
    return Response.json(tous);
  }

  if (req.method === "POST") {
    const body = await req.json();
    const { nom, genre, note, annee } = body;
    if (!nom) return Response.json({ error: "nom manquant" }, { status: 400 });
    const [inserted] = await db
      .insert(jeux)
      .values({ nom, genre: genre || null, note: note ? parseInt(note, 10) : null, annee: annee ? parseInt(annee, 10) : null })
      .returning();
    return Response.json(inserted, { status: 201 });
  }

  if (req.method === "DELETE" && idParam) {
    const id = parseInt(idParam, 10);
    await db.delete(jeux).where(eq(jeux.id, id));
    return new Response(null, { status: 204 });
  }

  return new Response("Method not allowed", { status: 405 });
};

export const config: Config = {
  path: ["/api/jeux", "/api/jeux/:id"],
};
