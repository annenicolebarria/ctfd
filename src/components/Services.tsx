import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "./ui/card";
import { Badge } from "./ui/badge";
import { 
  Globe, 
  Smartphone, 
  ShoppingCart, 
  Search, 
  Palette, 
  Zap 
} from "lucide-react";

export function Services() {
  const services = [
    {
      icon: Globe,
      title: "Custom Web Development",
      description: "Bespoke websites built with modern technologies, tailored to your specific business needs and goals.",
      features: ["React/Next.js", "TypeScript", "Responsive Design", "SEO Optimized"],
      color: "text-blue-500"
    },
    {
      icon: Smartphone,
      title: "Mobile-First Design",
      description: "Ensure your website looks and performs perfectly on all devices, from mobile phones to desktop computers.",
      features: ["Progressive Web Apps", "Touch Optimization", "Cross-Platform", "Performance Focused"],
      color: "text-green-500"
    },
    {
      icon: ShoppingCart,
      title: "E-commerce Solutions",
      description: "Complete online store development with secure payment processing and inventory management.",
      features: ["Payment Integration", "Inventory System", "Order Management", "Analytics Dashboard"],
      color: "text-purple-500"
    },
    {
      icon: Search,
      title: "SEO Optimization",
      description: "Boost your search engine rankings with technical SEO, content optimization, and performance improvements.",
      features: ["Technical SEO", "Page Speed", "Schema Markup", "Content Strategy"],
      color: "text-orange-500"
    },
    {
      icon: Palette,
      title: "UI/UX Design",
      description: "Create intuitive and engaging user interfaces that convert visitors into customers.",
      features: ["User Research", "Wireframing", "Prototyping", "Design Systems"],
      color: "text-pink-500"
    },
    {
      icon: Zap,
      title: "Performance Optimization",
      description: "Optimize your website for lightning-fast loading times and superior user experience.",
      features: ["Core Web Vitals", "Image Optimization", "Code Splitting", "CDN Setup"],
      color: "text-yellow-500"
    }
  ];

  return (
    <section id="services" className="py-16 lg:py-24 bg-muted/30">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center space-y-4 mb-16">
          <h2 className="text-3xl lg:text-5xl font-bold text-foreground">
            Services That <span className="text-primary">Deliver</span>
          </h2>
          <p className="text-lg text-muted-foreground max-w-2xl mx-auto">
            Comprehensive web development services to bring your digital vision to life. 
            From planning to deployment, I handle every aspect of your project.
          </p>
        </div>

        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          {services.map((service, index) => {
            const IconComponent = service.icon;
            return (
              <Card key={index} className="group hover:shadow-lg transition-all duration-300 border-border/50 hover:border-primary/20">
                <CardHeader className="space-y-4">
                  <div className={`w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center group-hover:scale-110 transition-transform duration-300`}>
                    <IconComponent className={`h-6 w-6 ${service.color}`} />
                  </div>
                  <div>
                    <CardTitle className="text-xl mb-2">{service.title}</CardTitle>
                    <CardDescription className="text-muted-foreground">
                      {service.description}
                    </CardDescription>
                  </div>
                </CardHeader>
                <CardContent>
                  <div className="flex flex-wrap gap-2">
                    {service.features.map((feature, featureIndex) => (
                      <Badge key={featureIndex} variant="secondary" className="text-xs">
                        {feature}
                      </Badge>
                    ))}
                  </div>
                </CardContent>
              </Card>
            );
          })}
        </div>
      </div>
    </section>
  );
}