import { Button } from "./ui/button";
import { Separator } from "./ui/separator";
import { Github, Twitter, Linkedin, Mail } from "lucide-react";

export function Footer() {
  const socialLinks = [
    { icon: Github, href: "https://github.com", label: "GitHub" },
    { icon: Twitter, href: "https://twitter.com", label: "Twitter" },
    { icon: Linkedin, href: "https://linkedin.com", label: "LinkedIn" },
    { icon: Mail, href: "mailto:hello@devcraft.com", label: "Email" }
  ];

  const navigation = {
    services: [
      { name: "Web Development", href: "#services" },
      { name: "E-commerce", href: "#services" },
      { name: "UI/UX Design", href: "#services" },
      { name: "SEO Optimization", href: "#services" }
    ],
    company: [
      { name: "About", href: "#about" },
      { name: "Portfolio", href: "#portfolio" },
      { name: "Process", href: "#about" },
      { name: "Contact", href: "#contact" }
    ],
    resources: [
      { name: "Blog", href: "#" },
      { name: "Case Studies", href: "#portfolio" },
      { name: "FAQ", href: "#" },
      { name: "Support", href: "#contact" }
    ]
  };

  return (
    <footer className="bg-card border-t border-border">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="py-12 lg:py-16">
          <div className="grid lg:grid-cols-4 gap-8">
            {/* Brand */}
            <div className="lg:col-span-1 space-y-4">
              <div>
                <span className="text-2xl font-bold text-primary">DevCraft</span>
                <p className="text-muted-foreground mt-2">
                  Creating exceptional web experiences that drive results and grow your business.
                </p>
              </div>
              
              <div className="flex space-x-2">
                {socialLinks.map((social, index) => {
                  const IconComponent = social.icon;
                  return (
                    <Button key={index} variant="ghost" size="icon" asChild>
                      <a href={social.href} aria-label={social.label}>
                        <IconComponent className="h-4 w-4" />
                      </a>
                    </Button>
                  );
                })}
              </div>
            </div>

            {/* Navigation */}
            <div className="lg:col-span-3 grid md:grid-cols-3 gap-8">
              <div>
                <h3 className="font-semibold text-foreground mb-4">Services</h3>
                <ul className="space-y-2">
                  {navigation.services.map((item, index) => (
                    <li key={index}>
                      <a 
                        href={item.href}
                        className="text-muted-foreground hover:text-primary transition-colors duration-200"
                      >
                        {item.name}
                      </a>
                    </li>
                  ))}
                </ul>
              </div>

              <div>
                <h3 className="font-semibold text-foreground mb-4">Company</h3>
                <ul className="space-y-2">
                  {navigation.company.map((item, index) => (
                    <li key={index}>
                      <a 
                        href={item.href}
                        className="text-muted-foreground hover:text-primary transition-colors duration-200"
                      >
                        {item.name}
                      </a>
                    </li>
                  ))}
                </ul>
              </div>

              <div>
                <h3 className="font-semibold text-foreground mb-4">Resources</h3>
                <ul className="space-y-2">
                  {navigation.resources.map((item, index) => (
                    <li key={index}>
                      <a 
                        href={item.href}
                        className="text-muted-foreground hover:text-primary transition-colors duration-200"
                      >
                        {item.name}
                      </a>
                    </li>
                  ))}
                </ul>
              </div>
            </div>
          </div>
        </div>

        <Separator />
        
        <div className="py-6 md:flex md:items-center md:justify-between">
          <div className="text-sm text-muted-foreground">
            © 2025 DevCraft. All rights reserved.
          </div>
          <div className="mt-4 md:mt-0">
            <div className="flex space-x-6 text-sm text-muted-foreground">
              <a href="#" className="hover:text-primary transition-colors duration-200">
                Privacy Policy
              </a>
              <a href="#" className="hover:text-primary transition-colors duration-200">
                Terms of Service
              </a>
              <a href="#" className="hover:text-primary transition-colors duration-200">
                Cookies
              </a>
            </div>
          </div>
        </div>
      </div>
    </footer>
  );
}