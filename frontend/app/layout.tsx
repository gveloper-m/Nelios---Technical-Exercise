import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "Nelios Technical Exercise",
  description: "Headless WordPress and Next.js item listing with filters"
};

export default function RootLayout({
  children
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en">
      <body>{children}</body>
    </html>
  );
}
