import { Button } from "./ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "./ui/card";
import { Input } from "./ui/input";
import { Textarea } from "./ui/textarea";
import { Label } from "./ui/label";
import { Badge } from "./ui/badge";
import { 
  Mail, 
  Phone, 
  MapPin, 
  Send, 
  Calendar,
  MessageCircle,
  Coffee
} from "lucide-react";
import { useState } from "react";

export function UniqueContact() {
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    projectType: "",
    message: ""
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    console.log("Form submitted:", formData);
    alert("Salamat! I'll get back to you within 24 hours.");
  };

  const handleChange = (field: string, value: string) => {
    setFormData(prev => ({ ...prev, [field]: value }));
  };

  const contactMethods = [
    {
      icon: Mail,
      title: "Email Me",
      value: "hello@webdev.ph",
      description: "Best for project inquiries",
      action: "Send Email",
      href: "mailto:hello@webdev.ph",
      color: "bg-blue-500"
    },
    {
      icon: Phone,
      title: "Call Me",
      value: "+63 917 123 4567",
      description: "Quick consultations",
      action: "Call Now", 
      href: "tel:+639171234567",
      color: "bg-green-500"
    },
    {
      icon: MessageCircle,
      title: "Telegram",
      value: "@webdevph",
      description: "Fast response guaranteed",
      action: "Message",
      href: "https://t.me/webdevph",
      color: "bg-blue-400"
    }
  ];

  const projectTypes = [
    { name: "Website Development", popular: true },
    { name: "E-commerce Store", popular: true },
    { name: "Web Application", popular: false },
    { name: "UI/UX Design", popular: false },
    { name: "Consulting", popular: false },
    { name: "Maintenance", popular: false }
  ];

  return (
    <section id="contact" className="py-24 bg-gradient-to-b from-background to-accent/10">
      <div className="container mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center space-y-4 mb-16">
          <h2 className="text-4xl lg:text-6xl font-bold">
            <span className="text-foreground">Let's</span>{" "}
            <span className="text-primary">Collaborate</span>
          </h2>
          <p className="text-xl text-muted-foreground max-w-3xl mx-auto">
            Ready to turn your idea into reality? Let's discuss your project 
            and create something amazing together.
          </p>
        </div>

        <div className="grid lg:grid-cols-3 gap-12">
          {/* Contact Methods */}
          <div className="lg:col-span-1 space-y-6">
            <div className="space-y-6">
              <h3 className="text-2xl font-semibold text-foreground">Get In Touch</h3>
              
              {contactMethods.map((method, index) => {
                const IconComponent = method.icon;
                return (
                  <Card key={index} className="group hover:shadow-lg transition-all duration-300 border-border/50 hover:border-primary/20">
                    <CardContent className="p-6">
                      <div className="flex items-start space-x-4">
                        <div className={`w-12 h-12 ${method.color} rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300`}>
                          <IconComponent className="h-6 w-6 text-white" />
                        </div>
                        <div className="flex-1 space-y-2">
                          <h4 className="font-semibold text-foreground">{method.title}</h4>
                          <p className="text-sm text-muted-foreground">{method.description}</p>
                          <div className="font-medium text-primary">{method.value}</div>
                          <Button variant="outline" size="sm" asChild className="mt-2">
                            <a href={method.href}>{method.action}</a>
                          </Button>
                        </div>
                      </div>
                    </CardContent>
                  </Card>
                );
              })}
            </div>

            {/* Quick Info */}
            <Card className="border-primary/20 bg-primary/5">
              <CardContent className="p-6 space-y-4">
                <div className="flex items-center space-x-2">
                  <Coffee className="h-5 w-5 text-primary" />
                  <span className="font-semibold text-foreground">Available For</span>
                </div>
                <div className="space-y-2">
                  <div className="flex items-center space-x-2">
                    <Calendar className="h-4 w-4 text-primary" />
                    <span className="text-sm text-muted-foreground">New projects starting February 2025</span>
                  </div>
                  <div className="flex items-center space-x-2">
                    <MapPin className="h-4 w-4 text-primary" />
                    <span className="text-sm text-muted-foreground">Manila, Philippines (Remote Worldwide)</span>
                  </div>
                </div>
                <Badge className="bg-primary text-primary-foreground">
                  Accepting New Clients
                </Badge>
              </CardContent>
            </Card>
          </div>

          {/* Contact Form */}
          <div className="lg:col-span-2">
            <Card className="border-border/50">
              <CardHeader>
                <CardTitle className="text-2xl text-foreground">Start Your Project</CardTitle>
                <p className="text-muted-foreground">
                  Tell me about your project and I'll get back to you with a detailed proposal.
                </p>
              </CardHeader>
              <CardContent className="space-y-6">
                <form onSubmit={handleSubmit} className="space-y-6">
                  <div className="grid md:grid-cols-2 gap-6">
                    <div className="space-y-2">
                      <Label htmlFor="name">Full Name *</Label>
                      <Input
                        id="name"
                        placeholder="Juan Dela Cruz"
                        value={formData.name}
                        onChange={(e) => handleChange("name", e.target.value)}
                        required
                      />
                    </div>
                    <div className="space-y-2">
                      <Label htmlFor="email">Email Address *</Label>
                      <Input
                        id="email"
                        type="email"
                        placeholder="juan@email.com"
                        value={formData.email}
                        onChange={(e) => handleChange("email", e.target.value)}
                        required
                      />
                    </div>
                  </div>

                  <div className="space-y-3">
                    <Label>Project Type *</Label>
                    <div className="grid grid-cols-2 md:grid-cols-3 gap-3">
                      {projectTypes.map((type, index) => (
                        <button
                          key={index}
                          type="button"
                          onClick={() => handleChange("projectType", type.name)}
                          className={`p-3 text-sm border border-border rounded-lg transition-all duration-200 text-left ${
                            formData.projectType === type.name
                              ? "border-primary bg-primary/10 text-primary"
                              : "hover:border-primary/50 text-foreground"
                          }`}
                        >
                          <div className="flex items-center justify-between">
                            <span>{type.name}</span>
                            {type.popular && (
                              <Badge variant="secondary" className="text-xs ml-2">
                                Popular
                              </Badge>
                            )}
                          </div>
                        </button>
                      ))}
                    </div>
                  </div>

                  <div className="space-y-2">
                    <Label htmlFor="message">Project Details *</Label>
                    <Textarea
                      id="message"
                      placeholder="Describe your project, goals, timeline, and any specific requirements..."
                      rows={5}
                      value={formData.message}
                      onChange={(e) => handleChange("message", e.target.value)}
                      required
                    />
                  </div>

                  <div className="flex flex-col sm:flex-row gap-4">
                    <Button 
                      type="submit" 
                      className="flex-1 bg-primary hover:bg-primary/90 text-lg py-6" 
                      size="lg"
                    >
                      <Send className="mr-2 h-5 w-5" />
                      Send Message
                    </Button>
                    <Button 
                      type="button" 
                      variant="outline" 
                      size="lg"
                      className="text-lg py-6"
                      asChild
                    >
                      <a href="#" className="flex items-center">
                        <Calendar className="mr-2 h-5 w-5" />
                        Schedule Call
                      </a>
                    </Button>
                  </div>
                </form>

                <div className="border-t border-border pt-6">
                  <p className="text-sm text-muted-foreground text-center">
                    Typically respond within 4-6 hours during business days (9AM-6PM PHT)
                  </p>
                </div>
              </CardContent>
            </Card>
          </div>
        </div>
      </div>
    </section>
  );
}